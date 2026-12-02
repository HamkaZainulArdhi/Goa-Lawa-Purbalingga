<?php

namespace Modules\Ticketing\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Ticketing\Models\AuditLog;

class AuditLogger
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public static function log(
        string $action,
        ?Model $entity = null,
        array $metadata = [],
        ?User $actor = null,
    ): AuditLog {
        $request = app()->runningInConsole() ? null : request();

        return AuditLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'action' => $action,
            'entity_type' => $entity ? $entity::class : null,
            'entity_id' => $entity?->getKey(),
            'metadata' => $metadata === [] ? null : $metadata,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
