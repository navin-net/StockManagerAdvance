<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;

class ActivityController extends Controller
{
    public function index(): JsonResponse
    {
        $activities = ActivityLog::query()
            ->latest('created_at')
            ->limit(40)
            ->get(['id', 'actor_name', 'action', 'subject_type', 'subject_id', 'subject_name', 'url', 'created_at'])
            ->map(fn (ActivityLog $activity) => [
                'id' => $activity->id,
                'actor' => $activity->actor_name,
                'action' => $activity->action,
                'type' => $activity->subject_type,
                'subject' => $activity->subject_name,
                'url' => $activity->url,
                'timestamp' => $activity->created_at?->toIso8601String(),
            ]);

        return response()->json($activities);
    }
}
