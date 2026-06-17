<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Criteria;
use App\Models\ScreeningResult;
use App\Services\PythonAIService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected PythonAIService $aiService;

    public function __construct(PythonAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        // Total stats
        $totalApplicants = Applicant::count();
        $totalScreened = ScreeningResult::whereNotNull('final_result')->count();
        
        $placedCount = ScreeningResult::where('final_result', 'Layak')->count();
        $notPlacedCount = ScreeningResult::where('final_result', 'Tidak Layak')->count();
        
        $placedPercentage = $totalScreened > 0 ? round(($placedCount / $totalScreened) * 100, 1) : 0;
        $notPlacedPercentage = $totalScreened > 0 ? round(($notPlacedCount / $totalScreened) * 100, 1) : 0;

        // Fetch model status from Python API
        $modelStatus = $this->aiService->getStatus();

        // Calculate averages for numerical features
        $avgScores = DB::table('applicant_scores')
            ->join('criterias', 'applicant_scores.criteria_id', '=', 'criterias.id')
            ->select('criterias.code', DB::raw('AVG(CAST(score_value AS FLOAT)) as average'))
            ->whereIn('criterias.code', ['C02', 'C04', 'C07', 'C10', 'C12'])
            ->groupBy('criterias.code')
            ->pluck('average', 'code')
            ->toArray();

        // Gather feature distributions for charts
        // C01 (Gender) distribution
        $genderDist = DB::table('applicant_scores')
            ->join('criterias', 'applicant_scores.criteria_id', '=', 'criterias.id')
            ->select('score_value', DB::raw('count(*) as total'))
            ->where('criterias.code', 'C01')
            ->groupBy('score_value')
            ->pluck('total', 'score_value')
            ->toArray();

        // C11 (Specialisation) distribution
        $specialisationDist = DB::table('applicant_scores')
            ->join('criterias', 'applicant_scores.criteria_id', '=', 'criterias.id')
            ->select('score_value', DB::raw('count(*) as total'))
            ->where('criterias.code', 'C11')
            ->groupBy('score_value')
            ->pluck('total', 'score_value')
            ->toArray();

        // C09 (Work Experience) distribution
        $workExpDist = DB::table('applicant_scores')
            ->join('criterias', 'applicant_scores.criteria_id', '=', 'criterias.id')
            ->select('score_value', DB::raw('count(*) as total'))
            ->where('criterias.code', 'C09')
            ->groupBy('score_value')
            ->pluck('total', 'score_value')
            ->toArray();

        return view('dashboard', [
            'totalApplicants' => $totalApplicants,
            'totalScreened' => $totalScreened,
            'placedCount' => $placedCount,
            'notPlacedCount' => $notPlacedCount,
            'placedPercentage' => $placedPercentage,
            'notPlacedPercentage' => $notPlacedPercentage,
            'modelStatus' => $modelStatus,
            'avgScores' => [
                'ssc' => round($avgScores['C02'] ?? 0, 1),
                'hsc' => round($avgScores['C04'] ?? 0, 1),
                'degree' => round($avgScores['C07'] ?? 0, 1),
                'emp' => round($avgScores['C10'] ?? 0, 1),
                'mba' => round($avgScores['C12'] ?? 0, 1),
            ],
            'genderDist' => [
                'Male' => $genderDist['L'] ?? 0,
                'Female' => $genderDist['P'] ?? 0,
            ],
            'specialisationDist' => [
                'Mkt_Fin' => $specialisationDist['Pemasaran & Keuangan'] ?? 0,
                'Mkt_HR' => $specialisationDist['Pemasaran & SDM'] ?? 0,
            ],
            'workExpDist' => [
                'Yes' => $workExpDist['Ya'] ?? 0,
                'No' => $workExpDist['Tidak'] ?? 0,
            ]
        ]);
    }

    public function presentation()
    {
        return view('presentation');
    }
}
