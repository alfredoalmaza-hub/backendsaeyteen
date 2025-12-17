<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Get all batches with installed aspirants
     */
    public function getBatches()
    {
        $batches = $this->reportService->getAllBatchesWithInstalledAspirants();

        return response()->json($batches);
    }

    /**
     * Get installed aspirants by batch
     */
    public function getBatchAspirants($batchId)
    {
        $data = $this->reportService->getInstalledAspirantsByBatch($batchId);

        return response()->json($data);
    }

    /**
     * Generate and download batch report PDF
     */
    public function downloadBatchReport(Batch $batch)
    {
        return $this->reportService->generateBatchReport($batch);
    }
}
