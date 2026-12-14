<?php

namespace App\Services;

class InvestmentPlans
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'slug' => 'beginner',
                'name' => 'Beginner Plan',
                'minimum' => 1000.0,
                'maximum' => 2000.0,
                'duration' => '7 Days',
                'roi' => 'Every Day',
                'capital_back' => true,
                'badge' => null,
                'featured' => false,
            ],
            [
                'slug' => 'platinum',
                'name' => 'Platinum Plan',
                'minimum' => 3000.0,
                'maximum' => 5500.0,
                'duration' => '18 Days',
                'roi' => 'Every Day',
                'capital_back' => false,
                'badge' => null,
                'featured' => false,
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium Plan',
                'minimum' => 30000.0,
                'maximum' => 300000.0,
                'duration' => '1 Day',
                'roi' => 'Every 7 Days',
                'capital_back' => true,
                'badge' => 'Top Performer',
                'featured' => true,
            ],
            [
                'slug' => 'standard-14x',
                'name' => 'Standard Plan 14x Leverage',
                'minimum' => 10000.0,
                'maximum' => 29999.0,
                'duration' => '1 Day',
                'roi' => 'Every 2 Weeks',
                'capital_back' => true,
                'badge' => null,
                'featured' => false,
            ],
            [
                'slug' => 'starter-12x',
                'name' => 'Starter Plan 12x Leverage',
                'minimum' => 5000.0,
                'maximum' => 9999.0,
                'duration' => '1 Day',
                'roi' => 'Every 7 Days',
                'capital_back' => true,
                'badge' => 'Recommended',
                'featured' => true,
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(?string $slug): ?array
    {
        if ($slug === null) {
            return null;
        }

        foreach (self::all() as $plan) {
            if ($plan['slug'] === strtolower(trim($slug))) {
                return $plan;
            }
        }

        return null;
    }

    public static function minimumFor(?string $slug): ?float
    {
        return self::find($slug)['minimum'] ?? null;
    }
}
