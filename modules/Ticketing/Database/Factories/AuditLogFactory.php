<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticketing\Models\AuditLog;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'actor_id' => null,
            'action' => 'test.action',
            'entity_type' => null,
            'entity_id' => null,
            'metadata' => null,
            'ip_address' => fake()->ipv4(),
            'user_agent' => 'PHPUnit',
            'created_at' => now(),
        ];
    }
}
