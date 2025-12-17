<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phase;
use App\Services\PhaseService;
use Illuminate\Http\Request;

class PhaseController extends Controller
{
    protected $phaseService;

    public function __construct(PhaseService $phaseService)
    {
        $this->phaseService = $phaseService;
    }

    /**
     * Activate phase (President only)
     */
    public function activate(Request $request, Phase $phase)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can activate a phase',
            ], 403);
        }

        $canActivate = $this->phaseService->canActivatePhase($phase);

        if (!$canActivate['can_activate']) {
            return response()->json([
                'message' => $canActivate['reason'],
            ], 422);
        }

        $phase = $this->phaseService->activatePhase($phase, $request->user()->id);

        return response()->json([
            'message' => 'Phase activated successfully',
            'phase' => $phase,
        ]);
    }

    /**
     * Complete phase (President only)
     */
    public function complete(Request $request, Phase $phase)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can complete a phase',
            ], 403);
        }

        try {
            $phase = $this->phaseService->completePhase($phase);

            return response()->json([
                'message' => 'Phase completed successfully',
                'phase' => $phase,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Reset phase attendance (President only)
     */
    public function resetAttendance(Request $request, Phase $phase)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can reset phase attendance',
            ], 403);
        }

        $phase = $this->phaseService->resetPhaseAttendance($phase);

        return response()->json([
            'message' => 'Phase attendance reset successfully',
            'phase' => $phase,
        ]);
    }

    /**
     * Reactivate phase (President only)
     */
    public function reactivate(Request $request, Phase $phase)
    {
        if (!$request->user()->isPresident()) {
            return response()->json([
                'message' => 'Only the President can reactivate a phase',
            ], 403);
        }

        try {
            $phase = $this->phaseService->reactivatePhase($phase);

            return response()->json([
                'message' => 'Phase reactivated successfully',
                'phase' => $phase,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
