<?php

namespace Database\Seeders;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SEED_SUPERADMIN_EMAIL');
        $password = env('SEED_SUPERADMIN_PASSWORD');
        $name = env('SEED_SUPERADMIN_NAME', 'Superadmin');

        if (! $email || ! $password) {
            return;
        }

        $household = Household::query()->firstOrCreate(
            ['name' => 'Platform'],
            ['pro_until' => null]
        );

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'household_id' => $household->id,
                'name' => $name,
                'role' => 'admin',
                'password' => Hash::make($password),
            ]
        );

        $user->assignRole('super_admin');
    }
}
