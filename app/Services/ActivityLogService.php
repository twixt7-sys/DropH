<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(?int $userId, string $action, ?string $description = null, ?Request $request = null): void
    {
        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $request?->ip(),
            'created_at' => now(),
        ]);
    }
}
