<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Batch;

class ClearDashboardCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH']) &&
            $response->getStatusCode() >= 200 &&
            $response->getStatusCode() < 300
        ) {
            Cache::forget('dashboard_stats');
            Cache::forget('analytics_all');

            $routeBatch = $request->route('batch');
            $batchId = null;

            if ($routeBatch instanceof Batch) {
                $batchId = $routeBatch->id;
            } elseif (is_numeric($routeBatch)) {
                $batchId = (int) $routeBatch;
            } elseif ($request->input('batch_id')) {
                $batchId = (int) $request->input('batch_id');
            }

            if ($batchId) {
                Cache::forget("analytics_batch_{$batchId}");
            }
        }

        return $response;
    }
}
