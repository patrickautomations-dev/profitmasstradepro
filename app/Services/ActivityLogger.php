<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserActivity;

class ActivityLogger
{
    public function log(?User $user, string $type, string $description, array $metadata = []): ?UserActivity
    {
        if (! $user) {
            return null;
        }

        return $user->activities()->create([
            'type' => $type,
            'description' => $description,
            'metadata' => $metadata ?: null,
        ]);
    }
}
