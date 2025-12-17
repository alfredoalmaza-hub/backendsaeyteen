<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Services\BatchService;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    protected $batchService;

    public function __construct(BatchService $batchService)
    {
        $this->batchService = $batchService;
    }

    /**
     * Get all batches
     */
    public function index()
    {
        $batches = Batch::with(['creator', 'phases'])
            ->withCount('aspirants')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($batches);
    }

    /**
     * Get active batch
     */
    public function active()
    {
        $batch = $this->batchService->getActiveBatch();

        // Treat "no active batch" as a normal 200 response
        if (!$batch) {
            return response()->json([
                'batch' => null,
                'message' => 'No active batch found',
            ], 200);
        }

        $batch->load([
            'phases',
            'aspirants' => fn($q) => $q->select([
                'id',
                'aspirant_id',
                'first_name',
                'last_name',
                'zone_id',
                'chapel_id',
                'batch_id',
                'is_installed',
            ]),
            'aspirants.zone:id,zone_number,name',
            'aspirants.chapel:id,name',
        ]);

        return response()->json([
            'batch' => $batch,
        ]);
    }

    /**
     * Create new batch
     */
    public function store(Request $request)
    {
        if ($this->batchService->hasActiveBatch()) {
            return response()->json([
                'message' => 'An active batch already exists. Please complete or delete it first.',
            ], 422);
        }

        $batch = $this->batchService->createBatch($request->user()->id);

        return response()->json($batch, 201);
    }

    /**
     * Get specific batch
     */
    public function show(Batch $batch)
    {
        $batch->load([
            'phases' => fn($q) => $q->withCount([
                'attendances as present_count' => fn($q) => $q->where('status', 'present'),
                'attendances as absent_count' => fn($q) => $q->where('status', 'absent'),
                'attendances as total_count',
            ]),
            'aspirants' => fn($q) => $q->select([
                'id',
                'aspirant_id',
                'first_name',
                'last_name',
                'zone_id',
                'chapel_id',
                'batch_id',
                'added_by',
                'is_installed',
                'created_at',
            ]),
            'aspirants.zone:id,zone_number,name',
            'aspirants.chapel:id,name',
            'aspirants.addedBy:id,username',
            'creator:id,username,role',
        ]);

        return response()->json($batch);
    }

    /**
     * Activate batch (President only)
     */
    public function activate(Request $request, Batch $batch)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can activate a batch',
            ], 403);
        }

        $batch = $this->batchService->activateBatch($batch, $request->user()->id);

        return response()->json([
            'message' => 'Batch activated successfully',
            'batch'   => $batch,
        ]);
    }

    /**
     * Delete batch (President only)
     */
    public function destroy(Request $request, Batch $batch)
{
    if (!$request->user()->isPresident()) {
        return response()->json([
            'message' => 'Only the President can delete a batch',
        ], 403);
    }

    if ($batch->status === 'active') {
        return response()->json([
            'message' => 'You must deactivate or complete the batch before deleting it.',
        ], 422);
    }

    $this->batchService->deleteBatch($batch);

    return response()->json([
        'message' => 'Batch deleted successfully',
    ]);
}


    /**
     * Complete batch (President only)
     */
    public function complete(Request $request, Batch $batch)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can complete a batch',
            ], 403);
        }

        $batch = $this->batchService->completeBatch($batch);

        return response()->json([
            'message' => 'Batch completed successfully. Aspirants marked as installed.',
            'batch'   => $batch,
        ]);
    }
}

