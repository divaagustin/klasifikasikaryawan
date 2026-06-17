<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonAIService
{
    protected string $url;
    protected string $key;

    public function __construct()
    {
        $this->url = env('AI_ENGINE_URL', 'http://127.0.0.1:8000');
        $this->key = env('AI_ENGINE_KEY', 'secret-api-key-12345');
    }

    /**
     * Get Python engine status.
     */
    public function getStatus(): array
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->key
            ])->timeout(5)->get("{$this->url}/");

            if ($response->successful()) {
                return $response->json();
            }

            return ['status' => 'offline', 'error' => 'HTTP ' . $response->status()];
        } catch (\Exception $e) {
            Log::error("Python AIService Error getting status: " . $e->getMessage());
            return ['status' => 'offline', 'error' => $e->getMessage()];
        }
    }

    /**
     * Train the model with candidates data.
     */
    public function train(array $candidates): array
    {
        try {
            // Transform data into format expected by FastAPI TrainRequest
            $payload = [
                'data' => array_map(function ($c) {
                    return [
                        'gender' => $c['gender'],
                        'ssc_percentage' => $c['ssc_percentage'],
                        'ssc_board' => $c['ssc_board'],
                        'hsc_percentage' => $c['hsc_percentage'],
                        'hsc_board' => $c['hsc_board'],
                        'hsc_subject' => $c['hsc_subject'],
                        'degree_percentage' => $c['degree_percentage'],
                        'undergrad_degree' => $c['undergrad_degree'],
                        'work_experience' => $c['work_experience'],
                        'emp_test_percentage' => $c['emp_test_percentage'],
                        'specialisation' => $c['specialisation'],
                        'mba_percent' => $c['mba_percent'],
                        'status' => $c['status'] ?? null,
                    ];
                }, $candidates)
            ];

            $response = Http::withHeaders([
                'X-API-KEY' => $this->key
            ])->timeout(30)->post("{$this->url}/train", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'error',
                'message' => 'Failed to train. Python API returned: ' . ($response->json()['detail'] ?? $response->body())
            ];
        } catch (\Exception $e) {
            Log::error("Python AIService Error during training: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Predict status for a candidate.
     */
    public function predict(array $candidate): array
    {
        try {
            $payload = [
                'gender' => $candidate['gender'],
                'ssc_percentage' => $candidate['ssc_percentage'],
                'ssc_board' => $candidate['ssc_board'],
                'hsc_percentage' => $candidate['hsc_percentage'],
                'hsc_board' => $candidate['hsc_board'],
                'hsc_subject' => $candidate['hsc_subject'],
                'degree_percentage' => $candidate['degree_percentage'],
                'undergrad_degree' => $candidate['undergrad_degree'],
                'work_experience' => $candidate['work_experience'],
                'emp_test_percentage' => $candidate['emp_test_percentage'],
                'specialisation' => $candidate['specialisation'],
                'mba_percent' => $candidate['mba_percent'],
            ];

            $response = Http::withHeaders([
                'X-API-KEY' => $this->key
            ])->timeout(10)->post("{$this->url}/predict", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'error',
                'message' => 'Prediction failed. Python API: ' . ($response->json()['detail'] ?? $response->body())
            ];
        } catch (\Exception $e) {
            Log::error("Python AIService Error during predict: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Bulk predict statuses.
     */
    public function bulkPredict(array $candidates): array
    {
        try {
            $payload = [
                'data' => array_map(function ($c) {
                    return [
                        'id' => $c['id'],
                        'gender' => $c['gender'],
                        'ssc_percentage' => $c['ssc_percentage'],
                        'ssc_board' => $c['ssc_board'],
                        'hsc_percentage' => $c['hsc_percentage'],
                        'hsc_board' => $c['hsc_board'],
                        'hsc_subject' => $c['hsc_subject'],
                        'degree_percentage' => $c['degree_percentage'],
                        'undergrad_degree' => $c['undergrad_degree'],
                        'work_experience' => $c['work_experience'],
                        'emp_test_percentage' => $c['emp_test_percentage'],
                        'specialisation' => $c['specialisation'],
                        'mba_percent' => $c['mba_percent'],
                    ];
                }, $candidates)
            ];

            $response = Http::withHeaders([
                'X-API-KEY' => $this->key
            ])->timeout(60)->post("{$this->url}/bulk-predict", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'error',
                'message' => 'Bulk prediction failed. Python API: ' . ($response->json()['detail'] ?? $response->body())
            ];
        } catch (\Exception $e) {
            Log::error("Python AIService Error during bulkPredict: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }
}
