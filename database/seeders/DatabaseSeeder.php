<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@progrest.app'],
            [
                'name' => 'ProgRest Admin',
                'password' => Hash::make('Admin@12345'),
                'onboarding_complete' => true,
                'fitness_level' => 'master',
                'xp' => 0,
                'rank' => 'E',
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        $this->call(DemoHistorySeeder::class);

        $this->command->info('Roles, admin, and veteran demo user created.');
        $this->command->info('Admin email: admin@progrest.app');
        $this->command->info('Admin password: Admin@12345');
        $this->command->warn('Run: php artisan progrest:seed-exercises  (to seed class paths & exercises)');
    }
}
