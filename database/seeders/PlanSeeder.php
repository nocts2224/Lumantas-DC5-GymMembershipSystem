<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'          => 'Basic Monthly',
                'description'   => 'Gym floor access during standard hours. Perfect for beginners.',
                'price'         => 499.00,
                'duration_days' => 30,
                'is_active'     => true,
            ],
            [
                'name'          => 'Premium Monthly',
                'description'   => '24/7 gym access, group classes, and locker room privileges.',
                'price'         => 899.00,
                'duration_days' => 30,
                'is_active'     => true,
            ],
            [
                'name'          => 'Quarterly Saver',
                'description'   => '3-month premium plan at a discounted rate. Save 15%.',
                'price'         => 2299.00,
                'duration_days' => 90,
                'is_active'     => true,
            ],
            [
                'name'          => 'Annual Elite',
                'description'   => 'Full year membership with personal trainer consultation and nutrition guide.',
                'price'         => 8999.00,
                'duration_days' => 365,
                'is_active'     => true,
            ],
            [
                'name'          => 'Student Plan',
                'description'   => 'Discounted plan for verified students. Off-peak hours only.',
                'price'         => 299.00,
                'duration_days' => 30,
                'is_active'     => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
