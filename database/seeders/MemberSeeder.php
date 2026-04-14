<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['John', 'Dela Cruz', 'john.delacruz@example.com', '09171234567', 'male'],
            ['Maria', 'Santos', 'maria.santos@example.com', '09181234567', 'female'],
            ['Pedro', 'Reyes', 'pedro.reyes@example.com', '09191234567', 'male'],
            ['Ana', 'Gonzales', 'ana.gonzales@example.com', '09201234567', 'female'],
            ['Mark', 'Lim', 'mark.lim@example.com', '09211234567', 'male'],
            ['Sofia', 'Garcia', 'sofia.garcia@example.com', '09221234567', 'female'],
            ['Carlo', 'Tan', 'carlo.tan@example.com', '09231234567', 'male'],
            ['Luisa', 'Cruz', 'luisa.cruz@example.com', '09241234567', 'female'],
            ['Miguel', 'Bautista', 'miguel.bautista@example.com', '09251234567', 'male'],
            ['Elena', 'Ramos', 'elena.ramos@example.com', '09261234567', 'female'],
            ['Jose', 'Villanueva', 'jose.villanueva@example.com', '09271234567', 'male'],
            ['Isabel', 'Torres', 'isabel.torres@example.com', '09281234567', 'female'],
        ];

        $plans = Plan::all();

        foreach ($members as $i => [$first, $last, $email, $phone, $gender]) {
            $plan = $plans->random();
            $joined = Carbon::now()->subDays(rand(1, 120));

            Member::create([
                'first_name'    => $first,
                'last_name'     => $last,
                'email'         => $email,
                'phone'         => $phone,
                'date_of_birth' => Carbon::now()->subYears(rand(18, 55))->subDays(rand(0, 365)),
                'gender'        => $gender,
                'address'       => 'Cebu City, Philippines',
                'plan_id'       => $plan->id,
                'joined_at'     => $joined,
                'expires_at'    => $joined->copy()->addDays($plan->duration_days),
                'status'        => $joined->copy()->addDays($plan->duration_days)->isPast() ? 'expired' : 'active',
            ]);
        }
    }
}
