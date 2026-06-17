<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\ApplicantScore;
use App\Models\Criteria;
use App\Models\ScreeningResult;
use App\Services\PythonAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicantController extends Controller
{
    protected PythonAIService $aiService;

    public function __construct(PythonAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Display a listing of candidates.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Applicant::with(['screeningResult', 'scores.criteria'])
            ->orderBy('id', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        if ($status) {
            if ($status === 'unscreened') {
                $query->whereDoesHave('screeningResult');
            } else {
                $query->whereHas('screeningResult', function($q) use ($status) {
                    $q->where('final_result', $status);
                });
            }
        }

        $applicants = $query->paginate(15)->withQueryString();

        return view('applicants.index', compact('applicants', 'search', 'status'));
    }

    /**
     * Show the form for creating a new candidate.
     */
    public function create()
    {
        $criterias = Criteria::orderBy('code')->get();
        return view('applicants.create', compact('criterias'));
    }

    /**
     * Store a newly created candidate.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'scores' => 'required|array',
            'scores.*' => 'required|string|max:50',
        ]);

        DB::transaction(function() use ($request) {
            $rowCount = Applicant::count() + 1;
            $regNo = 'REG-' . date('Y') . '-' . str_pad($rowCount, 4, '0', STR_PAD_LEFT);

            $applicant = Applicant::create([
                'registration_number' => $regNo,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            foreach ($request->scores as $criteriaId => $value) {
                ApplicantScore::create([
                    'applicant_id' => $applicant->id,
                    'criteria_id' => $criteriaId,
                    'score_value' => $value,
                ]);
            }

            // If user checked immediate screening
            if ($request->has('trigger_screening')) {
                $this->performScreeningForApplicant($applicant);
            }
        });

        return redirect()->route('applicants.index')->with('success', 'Calon karyawan berhasil ditambahkan.');
    }

    /**
     * Show candidate details.
     */
    public function show(Applicant $applicant)
    {
        $applicant->load(['scores.criteria', 'screeningResult']);
        return view('applicants.show', compact('applicant'));
    }

    /**
     * Remove candidate.
     */
    public function destroy(Applicant $applicant)
    {
        $applicant->delete();
        return redirect()->route('applicants.index')->with('success', 'Calon karyawan berhasil dihapus.');
    }

    /**
     * Show screening page.
     */
    public function showScreening(Applicant $applicant)
    {
        $applicant->load(['scores.criteria', 'screeningResult']);
        return view('applicants.screening', compact('applicant'));
    }

    /**
     * Perform screening classification.
     */
    public function screen(Applicant $applicant)
    {
        $result = $this->performScreeningForApplicant($applicant);

        if ($result['status'] === 'success') {
            return redirect()->route('applicants.index')->with('success', "Proses screening selesai: {$applicant->name} diklasifikasikan sebagai {$result['prediction']} (" . ($result['probability'] * 100) . "%).");
        }

        return redirect()->route('applicants.index')->with('error', "Screening gagal: " . $result['message']);
    }

    /**
     * Trigger bulk screening for all unscreened candidates.
     */
    public function bulkScreen()
    {
        // Fetch applicants who don't have a screening result
        $unscreened = Applicant::whereDoesHave('screeningResult')
            ->with('scores.criteria')
            ->get();

        if ($unscreened->isEmpty()) {
            return redirect()->route('applicants.index')->with('info', 'Tidak ada calon karyawan yang belum discreening.');
        }

        // Prepare data for Python bulk-predict API
        $criteriaMap = [
            'C01' => 'gender',
            'C02' => 'ssc_percentage',
            'C03' => 'ssc_board',
            'C04' => 'hsc_percentage',
            'C05' => 'hsc_board',
            'C06' => 'hsc_subject',
            'C07' => 'degree_percentage',
            'C08' => 'undergrad_degree',
            'C09' => 'work_experience',
            'C10' => 'emp_test_percentage',
            'C11' => 'specialisation',
            'C12' => 'mba_percent',
        ];

        $candidatesData = [];
        foreach ($unscreened as $applicant) {
            $candidate = ['id' => $applicant->id];
            foreach ($applicant->scores as $score) {
                $code = $score->criteria->code;
                if (isset($criteriaMap[$code])) {
                    $candidate[$criteriaMap[$code]] = $score->score_value;
                }
            }
            // Ensure we have all features
            if (count($candidate) === 13) {
                $candidatesData[] = $candidate;
            }
        }

        if (empty($candidatesData)) {
            return redirect()->route('applicants.index')->with('error', 'Gagal memproses data calon karyawan untuk screening massal.');
        }

        $result = $this->aiService->bulkPredict($candidatesData);

        if (isset($result['status']) && $result['status'] === 'success') {
            DB::transaction(function() use ($result) {
                foreach ($result['predictions'] as $pred) {
                    ScreeningResult::updateOrCreate(
                        ['applicant_id' => $pred['applicant_id']],
                        [
                            'final_result' => $pred['prediction'],
                            'probability_score' => $pred['probability'],
                            'processed_at' => now(),
                        ]
                    );
                }
            });

            return redirect()->route('applicants.index')->with('success', count($result['predictions']) . ' calon karyawan berhasil discreening secara massal.');
        }

        return redirect()->route('applicants.index')->with('error', 'Screening massal gagal: ' . ($result['message'] ?? 'Unknown error'));
    }

    /**
     * Show import form.
     */
    public function showImport()
    {
        return view('applicants.import');
    }

    /**
     * Import candidates from CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $csvPath = $file->getRealPath();
        
        $handle = fopen($csvPath, 'r');
        $headers = fgetcsv($handle, 0, ';', '"', '\\'); // Split by semicolon as in the dataset

        if (!$headers) {
            fclose($handle);
            return redirect()->back()->with('error', 'Gagal membaca header file CSV.');
        }

        $criteriaMap = [
            'gender' => 'C01',
            'ssc_percentage' => 'C02',
            'ssc_board' => 'C03',
            'hsc_percentage' => 'C04',
            'hsc_board' => 'C05',
            'hsc_subject' => 'C06',
            'degree_percentage' => 'C07',
            'undergrad_degree' => 'C08',
            'work_experience' => 'C09',
            'emp_test_percentage' => 'C10',
            'specialisation' => 'C11',
            'mba_percent' => 'C12',
            'status' => 'status'
        ];

        // Fetch criteria IDs
        $criteriaIds = Criteria::pluck('id', 'code')->toArray();
        $importedCount = 0;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
                if (count($row) < count($headers)) {
                    continue;
                }

                $data = array_combine($headers, $row);
                $rowCount = Applicant::count() + 1;
                $regNo = 'REG-' . date('Y') . '-' . str_pad($rowCount, 4, '0', STR_PAD_LEFT);
                $genderVal = strtoupper(trim($data['gender']));
                $genderLabel = ($genderVal === 'L' || $genderVal === 'M') ? 'Laki-laki' : 'Perempuan';
                $name = "Kandidat " . $genderLabel . " #" . str_pad($rowCount, 3, '0', STR_PAD_LEFT);

                $applicant = Applicant::create([
                    'registration_number' => $regNo,
                    'name' => $name,
                    'email' => 'candidate' . $rowCount . '@example.com',
                    'phone' => '0812' . str_pad($rowCount, 8, '0', STR_PAD_LEFT),
                ]);

                foreach ($criteriaMap as $csvHeader => $code) {
                    if ($code === 'status') {
                        continue;
                    }
                    ApplicantScore::create([
                        'applicant_id' => $applicant->id,
                        'criteria_id' => $criteriaIds[$code],
                        'score_value' => $data[$csvHeader],
                    ]);
                }

                // If status exists in imported CSV, save as screening result
                if (isset($data['status'])) {
                    ScreeningResult::create([
                        'applicant_id' => $applicant->id,
                        'final_result' => $data['status'],
                        'probability_score' => 1.0,
                        'processed_at' => now(),
                    ]);
                }

                $importedCount++;
            }
            DB::commit();
            fclose($handle);

            return redirect()->route('applicants.index')->with('success', "{$importedCount} calon karyawan berhasil diimpor dari file CSV.");
        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);
            return redirect()->back()->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }

    /**
     * Trigger model retraining from dashboard.
     */
    public function trainModel()
    {
        $applicants = Applicant::with(['scores.criteria', 'screeningResult'])->get();
        
        $criteriaMap = [
            'C01' => 'gender',
            'C02' => 'ssc_percentage',
            'C03' => 'ssc_board',
            'C04' => 'hsc_percentage',
            'C05' => 'hsc_board',
            'C06' => 'hsc_subject',
            'C07' => 'degree_percentage',
            'C08' => 'undergrad_degree',
            'C09' => 'work_experience',
            'C10' => 'emp_test_percentage',
            'C11' => 'specialisation',
            'C12' => 'mba_percent',
        ];

        $candidatesData = [];

        if ($applicants->isNotEmpty() && $applicants->count() >= 10) {
            foreach ($applicants as $applicant) {
                $candidate = [];
                if (!$applicant->screeningResult) {
                    continue;
                }

                foreach ($applicant->scores as $score) {
                    $code = $score->criteria->code;
                    if (isset($criteriaMap[$code])) {
                        $candidate[$criteriaMap[$code]] = $score->score_value;
                    }
                }
                $candidate['status'] = $applicant->screeningResult->final_result;
                
                if (count($candidate) === 13) {
                    $candidatesData[] = $candidate;
                }
            }
        }

        // Fallback to training directly from Job_Placement_Data.csv
        if (count($candidatesData) < 10) {
            $csvPath = base_path('Job_Placement_Data.csv');
            if (file_exists($csvPath)) {
                $file = fopen($csvPath, 'r');
                $headers = fgetcsv($file, 0, ';', '"', '\\');
                if ($headers) {
                    while (($row = fgetcsv($file, 0, ';', '"', '\\')) !== false) {
                        if (count($row) < count($headers)) continue;
                        $data = array_combine($headers, $row);
                        $candidatesData[] = [
                            'gender' => $data['gender'],
                            'ssc_percentage' => $data['ssc_percentage'],
                            'ssc_board' => $data['ssc_board'],
                            'hsc_percentage' => $data['hsc_percentage'],
                            'hsc_board' => $data['hsc_board'],
                            'hsc_subject' => $data['hsc_subject'],
                            'degree_percentage' => $data['degree_percentage'],
                            'undergrad_degree' => $data['undergrad_degree'],
                            'work_experience' => $data['work_experience'],
                            'emp_test_percentage' => $data['emp_test_percentage'],
                            'specialisation' => $data['specialisation'],
                            'mba_percent' => $data['mba_percent'],
                            'status' => $data['status'],
                        ];
                    }
                }
                fclose($file);
            }
        }

        if (count($candidatesData) < 10) {
            return redirect()->back()->with('error', 'Sampel data latih terlalu sedikit dan dataset bawaan tidak ditemukan.');
        }

        $result = $this->aiService->train($candidatesData);

        if (isset($result['status']) && $result['status'] === 'success') {
            $msg = "Model berhasil dilatih ulang! Akurasi Latih: " . ($result['metrics']['train_accuracy'] * 100) . "%, Akurasi Uji: " . ($result['metrics']['test_accuracy'] * 100) . "%.";
            return redirect()->back()->with('success', $msg);
        }

        return redirect()->back()->with('error', 'Gagal melatih model: ' . ($result['message'] ?? 'Unknown error'));
    }

    /**
     * Delete all candidates from the database (admin only).
     */
    public function deleteAll()
    {
        if (auth()->user()->role !== 'admin_hrd') {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function() {
            // Delete all applicants (cascade deletes scores and results)
            Applicant::query()->delete();
        });

        return redirect()->route('applicants.index')->with('success', 'Semua data calon karyawan berhasil dihapus. Model AI tetap dapat dilatih ulang menggunakan dataset bawaan.');
    }

    /**
     * Show report export page.
     */
    public function report()
    {
        $applicants = Applicant::with(['screeningResult', 'scores.criteria'])->get();
        
        $placedCount = ScreeningResult::where('final_result', 'Layak')->count();
        $notPlacedCount = ScreeningResult::where('final_result', 'Tidak Layak')->count();
        
        return view('applicants.report', compact('applicants', 'placedCount', 'notPlacedCount'));
    }

    /**
     * Export screening report to CSV.
     */
    public function exportCsv()
    {
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=laporan_screening_karyawan.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $applicants = Applicant::with(['screeningResult', 'scores.criteria'])->get();

        $callback = function() use($applicants) {
            $file = fopen('php://output', 'w');
            
            // Header columns
            fputcsv($file, [
                'No. Registrasi', 
                'Nama Lengkap', 
                'Email', 
                'Telepon', 
                'Gender', 
                'Nilai SMP %', 
                'Nilai SMA/SMK %', 
                'IPK S1', 
                'Tes Kerja %', 
                'IPK S2', 
                'Status Screening', 
                'Probabilitas'
            ], ';');

            foreach ($applicants as $app) {
                // Fetch score values mapping criteria codes
                $scores = $app->scores->pluck('score_value', 'criteria.code')->toArray();
                
                fputcsv($file, [
                    $app->registration_number,
                    $app->name,
                    $app->email,
                    $app->phone,
                    $scores['C01'] ?? '',
                    $scores['C02'] ?? '',
                    $scores['C04'] ?? '',
                    $scores['C07'] ?? '',
                    $scores['C10'] ?? '',
                    $scores['C12'] ?? '',
                    $app->screeningResult->final_result ?? 'Belum Discreening',
                    $app->screeningResult->probability_score ?? ''
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper to perform individual screening API call.
     */
    protected function performScreeningForApplicant(Applicant $applicant): array
    {
        $applicant->load('scores.criteria');
        
        $criteriaMap = [
            'C01' => 'gender',
            'C02' => 'ssc_percentage',
            'C03' => 'ssc_board',
            'C04' => 'hsc_percentage',
            'C05' => 'hsc_board',
            'C06' => 'hsc_subject',
            'C07' => 'degree_percentage',
            'C08' => 'undergrad_degree',
            'C09' => 'work_experience',
            'C10' => 'emp_test_percentage',
            'C11' => 'specialisation',
            'C12' => 'mba_percent',
        ];

        $candidate = [];
        foreach ($applicant->scores as $score) {
            $code = $score->criteria->code;
            if (isset($criteriaMap[$code])) {
                $candidate[$criteriaMap[$code]] = $score->score_value;
            }
        }

        if (count($candidate) < 12) {
            return [
                'status' => 'error',
                'message' => 'Data kriteria pelamar kurang dari 12.'
            ];
        }

        $result = $this->aiService->predict($candidate);

        if (isset($result['status']) && $result['status'] === 'success') {
            ScreeningResult::updateOrCreate(
                ['applicant_id' => $applicant->id],
                [
                    'final_result' => $result['prediction'],
                    'probability_score' => $result['probability'],
                    'processed_at' => now(),
                ]
            );

            return [
                'status' => 'success',
                'prediction' => $result['prediction'],
                'probability' => $result['probability']
            ];
        }

        return [
            'status' => 'error',
            'message' => $result['message'] ?? 'Unknown error'
        ];
    }
}
