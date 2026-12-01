<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('services.seed_accounts.admin_password');
        $staffPassword = config('services.seed_accounts.staff_password');

        if (
            ! \is_string($adminPassword)
            || \strlen($adminPassword) < 16
            || ! \is_string($staffPassword)
            || \strlen($staffPassword) < 16
        ) {
            throw new \RuntimeException(
                'Set ADMIN_SEED_PASSWORD and STAFF_SEED_PASSWORD to values of at least 16 characters before running AdminSeeder.'
            );
        }

        Admin::firstOrCreate(
            ['email' => 'Rithveasna8@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'status' => 1,
            ]
        );

        Admin::firstOrCreate(
            ['email' => 'Rithveasna093@gmail.com'],
            [
                'name' => 'Staff User',
                'password' => Hash::make($staffPassword),
                'role' => 'staff',
                'status' => 1,
            ]
        );
    }
}
