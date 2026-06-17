<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\ApplicantScore;
use App\Models\Criteria;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class JobPlacementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function up(): void
    {
        // Check if database seeder has run
    }

    public function run(): void
    {
        // 1. Create Default Users
        User::firstOrCreate(
            ['email' => 'admin@karyawan.com'],
            [
                'name' => 'HRD Admin',
                'password' => Hash::make('password'),
                'role' => 'admin_hrd',
            ]
        );

        User::firstOrCreate(
            ['email' => 'manager@karyawan.com'],
            [
                'name' => 'General Manager',
                'password' => Hash::make('password'),
                'role' => 'manager',
            ]
        );

        // 2. Define and Seed Criteria
        $criterias = [
            ['code' => 'C01', 'criteria_name' => 'Jenis Kelamin', 'weight' => 1.0],
            ['code' => 'C02', 'criteria_name' => 'Rata-rata Nilai Rapor/Ijazah SMP', 'weight' => 1.0],
            ['code' => 'C03', 'criteria_name' => 'Tipe Sekolah SMP', 'weight' => 1.0],
            ['code' => 'C04', 'criteria_name' => 'Rata-rata Nilai Rapor/Ijazah SMA/SMK', 'weight' => 1.0],
            ['code' => 'C05', 'criteria_name' => 'Tipe Sekolah SMA/SMK', 'weight' => 1.0],
            ['code' => 'C06', 'criteria_name' => 'Jurusan SMA/SMK', 'weight' => 1.0],
            ['code' => 'C07', 'criteria_name' => 'IPK Kuliah S1 / Sarjana', 'weight' => 1.0],
            ['code' => 'C08', 'criteria_name' => 'Bidang Studi S1', 'weight' => 1.0],
            ['code' => 'C09', 'criteria_name' => 'Pengalaman Kerja', 'weight' => 1.0],
            ['code' => 'C10', 'criteria_name' => 'Nilai Tes Kemampuan Kerja', 'weight' => 1.0],
            ['code' => 'C11', 'criteria_name' => 'Spesialisasi S2 / Pascasarjana', 'weight' => 1.0],
            ['code' => 'C12', 'criteria_name' => 'IPK MBA / S2', 'weight' => 1.0],
        ];

        $criteriaIds = [];
        foreach ($criterias as $c) {
            $created = Criteria::updateOrCreate(['code' => $c['code']], [
                'criteria_name' => $c['criteria_name'],
                'weight' => $c['weight']
            ]);
            $criteriaIds[$c['code']] = $created->id;
        }

        // 3. Load and parse Job_Placement_Data.csv
        $csvPath = base_path('Job_Placement_Data.csv');
        if (!file_exists($csvPath)) {
            $this->command->error("Job_Placement_Data.csv not found at: {$csvPath}");
            return;
        }

        $file = fopen($csvPath, 'r');
        $headers = fgetcsv($file, 0, ';', '"', '\\'); // Split by semicolon

        if (!$headers) {
            $this->command->error("Unable to parse CSV headers.");
            return;
        }

        // Map header column name to criteria code
        $headerMap = [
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
            'status' => 'status' // target label
        ];

        $rowCount = 0;
        $this->command->info("Seeding candidates from Job_Placement_Data.csv...");

        while (($row = fgetcsv($file, 0, ';', '"', '\\')) !== false) {
            if (count($row) < count($headers)) {
                continue; // skip malformed lines
            }

            // Combine row with header keys
            $data = array_combine($headers, $row);
            $rowCount++;

            // Create applicant
            $regNo = 'REG-' . date('Y') . '-' . str_pad($rowCount, 4, '0', STR_PAD_LEFT);
            $genderLabel = ($data['gender'] === 'L') ? 'Laki-laki' : 'Perempuan';
            $name = "Kandidat " . $genderLabel . " #" . str_pad($rowCount, 3, '0', STR_PAD_LEFT);
            $email = 'kandidat' . $rowCount . '@example.com';
            $phone = '0812' . str_pad($rowCount, 8, '0', STR_PAD_LEFT);

            $applicant = Applicant::create([
                'registration_number' => $regNo,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
            ]);

            // Save scores for each of the 12 features
            foreach ($headerMap as $csvHeader => $criteriaCode) {
                if ($criteriaCode === 'status') {
                    continue; // Skip target variable
                }

                ApplicantScore::create([
                    'applicant_id' => $applicant->id,
                    'criteria_id' => $criteriaIds[$criteriaCode],
                    'score_value' => $data[$csvHeader],
                ]);
            }

            // Save screening result
            ScreeningResult::create([
                'applicant_id' => $applicant->id,
                'final_result' => $data['status'], // 'Placed' or 'Not Placed'
                'probability_score' => 1.0, // Ground truth
                'processed_at' => now(),
            ]);
        }

        fclose($file);
        $this->command->info("Successfully seeded {$rowCount} candidates!");
    }
}
