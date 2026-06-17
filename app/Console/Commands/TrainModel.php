<?php

namespace App\Console\Commands;

use App\Models\Applicant;
use App\Services\PythonAIService;
use Illuminate\Console\Command;

class TrainModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'model:train';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trigger training of the Naive Bayes Classifier in the Python AI Engine using database data';

    /**
     * Execute the console command.
     */
    public function handle(PythonAIService $aiService)
    {
        $applicants = Applicant::with(['scores.criteria', 'screeningResult'])->get();
        $candidatesData = [];

        // Define standard keys mapping criteria codes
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

        // If database has candidates, use them
        if ($applicants->isNotEmpty() && $applicants->count() >= 10) {
            $this->info("Fetching candidates from database (Total: " . $applicants->count() . ")...");
            foreach ($applicants as $applicant) {
                $candidate = [];
                if (!$applicant->screeningResult) {
                    continue; // skip candidates without status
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

        // Fallback to Job_Placement_Data.csv if database data is insufficient
        if (count($candidatesData) < 10) {
            $this->info("Database has insufficient data. Falling back to training from Job_Placement_Data.csv...");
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
            } else {
                $this->error("Job_Placement_Data.csv not found at {$csvPath} and database has no data.");
                return 1;
            }
        }

        $this->info("Found " . count($candidatesData) . " valid candidates for training.");
        $this->info("Sending training request to Python AI Engine...");
        
        $result = $aiService->train($candidatesData);
        
        if (isset($result['status']) && $result['status'] === 'success') {
            $this->info("Model trained successfully!");
            $this->info("Train Accuracy: " . ($result['metrics']['train_accuracy'] * 100) . "%");
            $this->info("Test Accuracy: " . ($result['metrics']['test_accuracy'] * 100) . "%");
            $this->info("Total Samples: " . $result['metrics']['total_samples']);
            return 0;
        } else {
            $this->error("Training failed: " . ($result['message'] ?? 'Unknown error'));
            return 1;
        }
    }
}
