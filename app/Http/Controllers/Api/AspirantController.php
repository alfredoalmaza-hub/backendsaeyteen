<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aspirant;
use App\Models\Zone;
use App\Models\Chapel;
use App\Models\Batch;
use App\Services\AspirantService;
use App\Services\BatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AspirantController extends Controller
{
    protected $aspirantService;
    protected $batchService;

    public function __construct(AspirantService $aspirantService, BatchService $batchService)
    {
        $this->aspirantService = $aspirantService;
        $this->batchService = $batchService;
    }

    /**
     * Get all aspirants with filters
     */
    public function index(Request $request)
    {
        $query = Aspirant::select([
            'id', 'aspirant_id', 'first_name', 'last_name', 'contact_number',
            'birthdate', 'zone_id', 'chapel_id', 'batch_id', 'added_by',
            'is_installed', 'created_at', 'updated_at'
        ])->with([
            'zone:id,zone_number,name',
            'chapel:id,name,zone_id',
            'batch:id,name,status',
            'addedBy:id,username'
        ]);

        // Filter by batch
        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Filter by zone
        if ($request->has('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        // Filter by chapel
        if ($request->has('chapel_id')) {
            $query->where('chapel_id', $request->chapel_id);
        }

        // Filter by installation status
        if ($request->has('is_installed')) {
            $query->where('is_installed', $request->boolean('is_installed'));
        }

        // Search by name or aspirant_id
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('aspirant_id', 'like', "%{$search}%");
            });
        }

        // For optimal performance, use pagination with per_page parameter
        // Default to returning all results for backward compatibility with existing frontend
        $perPage = $request->input('per_page');

        if ($perPage) {
            // Paginated response for frontend that supports pagination
            $result = $query->orderBy('created_at', 'asc')->paginate($perPage);
            return response()->json($result);
        }

        // Return all results as simple array for backward compatibility
        // Frontend expects: response.data to be an array
        $aspirants = $query->orderBy('created_at', 'asc')->get();

        return response()->json($aspirants);
    }    /**
     * Create new aspirant
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'contact_number' => 'required|string',
            'birthdate' => 'required|date',
            'zone_id' => 'required|exists:zones,id',
            'chapel_id' => 'required|exists:chapels,id',
        ]);

        // Get active batch
        $activeBatch = $this->batchService->getActiveBatch();

        if (!$activeBatch) {
            return response()->json([
                'message' => 'No active batch found. Please create and activate a batch first.',
            ], 422);
        }

        // Check if adding is still allowed
        $activePhase = $activeBatch->activePhase();
        if ($activePhase && $activePhase->phase_number > 1) {
            return response()->json([
                'message' => 'Cannot add aspirants after Phase 1 has been activated.',
            ], 422);
        }

        // Check for duplicates based on first and last name
        $duplicateCheck = $this->aspirantService->checkDuplicate(
            $request->first_name,
            $request->last_name
        );

        if ($duplicateCheck['is_duplicate']) {
            return response()->json([
                'message' => 'A person with the same first and last name already exists.',
                'duplicate' => $duplicateCheck['duplicate'],
                'action_required' => true,
                'new_data' => [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'contact_number' => $request->contact_number,
                    'birthdate' => $request->birthdate,
                    'zone_id' => $request->zone_id,
                    'chapel_id' => $request->chapel_id,
                ]
            ], 409);
        }

        $aspirant = $this->aspirantService->createAspirant(
            $request->all(),
            $request->user()->id,
            $activeBatch->id
        );

        return response()->json($aspirant, 201);
    }

    /**
     * Import aspirants from CSV
     */
    public function importCsv(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,txt',
        'batch_id' => 'required|exists:batches,id',
    ]);

    $batch = Batch::findOrFail($request->batch_id);

    // Optional: enforce your “only phase 1” rule per this batch
    $activePhase = $batch->activePhase();
    if ($activePhase && $activePhase->phase_number > 1) {
        return response()->json([
            'message' => 'Cannot add aspirants after Phase 1 has been activated.',
        ], 422);
    }

    $file = $request->file('file');
    $csvData = array_map('str_getcsv', file($file->getRealPath()));
    $headers = array_shift($csvData);
    $formattedData = array_map(function ($row) use ($headers) {
        return array_combine($headers, $row);
    }, $csvData);

    $result = $this->aspirantService->importFromCsv(
        $formattedData,
        $request->user()->id,
        $batch->id
    );

    return response()->json([
        'message'    => 'CSV import completed',
        'imported'   => count($result['imported']),
        'duplicates' => $result['duplicates'],
        'errors'     => $result['errors'],
    ]);
}


    /**
     * Get specific aspirant
     */
    public function show(Aspirant $aspirant)
    {
        $aspirant->load([
            'zone:id,zone_number,name',
            'chapel:id,name,zone_id',
            'batch:id,name,status',
            'addedBy:id,username',
            'attendances.phase'
        ]);

        return response()->json($aspirant);
    }

    /**
     * Update aspirant
     */
    public function update(Request $request, Aspirant $aspirant)
    {
        $request->validate([
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'contact_number' => 'sometimes|string',
            'birthdate' => 'sometimes|date',
            'zone_id' => 'sometimes|exists:zones,id',
            'chapel_id' => 'sometimes|exists:chapels,id',
        ]);

        // Only update the allowed fields to prevent mass assignment issues
        $aspirant->update($request->only([
            'first_name',
            'last_name',
            'contact_number',
            'birthdate',
            'zone_id',
            'chapel_id'
        ]));

        // Reload relationships for the response
        $aspirant->load(['zone', 'chapel', 'batch', 'addedBy']);

        return response()->json($aspirant);
    }

    /**
     * Delete aspirant
     */
    public function destroy(Aspirant $aspirant)
    {
        $aspirant->delete();

        return response()->json([
            'message' => 'Aspirant deleted successfully',
        ]);
    }

    /**
     * Handle duplicate aspirant - replace or keep existing
     */
    public function handleDuplicate(Request $request)
    {
        $request->validate([
            'action' => 'required|in:replace,keep',
            'duplicate_id' => 'required|exists:aspirants,id',
            'new_data' => 'required_if:action,replace|array',
            'new_data.first_name' => 'required_if:action,replace|string',
            'new_data.last_name' => 'required_if:action,replace|string',
            'new_data.contact_number' => 'required_if:action,replace|string',
            'new_data.birthdate' => 'required_if:action,replace|date',
            'new_data.zone_id' => 'required_if:action,replace|exists:zones,id',
            'new_data.chapel_id' => 'required_if:action,replace|exists:chapels,id',
        ]);

        $duplicate = Aspirant::findOrFail($request->duplicate_id);

        if ($request->action === 'replace') {
            // Update the existing aspirant with new data
            $duplicate->update([
                'first_name' => $request->new_data['first_name'],
                'last_name' => $request->new_data['last_name'],
                'contact_number' => $request->new_data['contact_number'],
                'birthdate' => $request->new_data['birthdate'],
                'zone_id' => $request->new_data['zone_id'],
                'chapel_id' => $request->new_data['chapel_id'],
            ]);

            $duplicate->load([
                'zone:id,zone_number,name',
                'chapel:id,name',
                'batch:id,name,status',
                'addedBy:id,username'
            ]);

            return response()->json([
                'message' => 'Aspirant information updated successfully',
                'aspirant' => $duplicate,
            ]);
        } else {
            // Keep existing - just return success
            return response()->json([
                'message' => 'Kept existing aspirant data',
                'aspirant' => $duplicate,
            ]);
        }
    }

    /**
     * Get zones
     */
    public function getZones()
    {
        $zones = Cache::remember('zones_list', 3600, function () {
            return Zone::orderBy('zone_number')->get();
        });
        return response()->json($zones);
    }

    /**
     * Get chapels by zone
     */
    public function getChapels(Request $request)
    {
        $query = Chapel::query();

        if ($request->has('zone_id')) {
            $zoneId = $request->zone_id;
            $cacheKey = "chapels_zone_{$zoneId}";

            $chapels = Cache::remember($cacheKey, 3600, function () use ($zoneId) {
                return Chapel::where('zone_id', $zoneId)
                    ->orderBy('name')
                    ->get();
            });
        } else {
            $chapels = Cache::remember('chapels_all', 3600, function () {
                return Chapel::orderBy('name')->get();
            });
        }

        return response()->json($chapels);
    }

    public function updateStatus(Request $request, \App\Models\Aspirant $aspirant)
{
    $data = $request->validate([
        'status' => 'required|string|in:present,absent,installed',
    ]);

    // Map string status to your existing boolean column
    $aspirant->is_installed = $data['status'] === 'installed';

    $aspirant->save();

    return response()->json([
        'message'  => 'Aspirant status updated successfully',
        'aspirant' => $aspirant,
    ]);
}

}
