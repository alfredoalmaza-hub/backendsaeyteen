<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Get dashboard statistics
     */
    public function index()
    {
        // Cache dashboard stats for 5 minutes to reduce database load
        $stats = Cache::remember('dashboard_stats', 300, function () {
            return $this->reportService->getDashboardStats();
        });

        return response()->json($stats);
    }

    /**
     * Get recruitment analytics
     */
    public function analytics(Request $request)
    {
        $batchId = $request->input('batch_id');

        // Cache analytics with batch-specific key
        $cacheKey = $batchId ? "analytics_batch_{$batchId}" : 'analytics_all';

        $analytics = Cache::remember($cacheKey, 300, function () use ($batchId) {
            return $this->reportService->getRecruitmentAnalytics($batchId);
        });

        return response()->json($analytics);
    }
}
