<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing users to avoid duplicate errors
        // User::truncate();

        User::firstOrCreate(
            ['email' => 'admin@bjb.com'],
            [
                'name' => 'Admin Utama',
                'unit_kerja' => 'IT Department',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'atasan@bjb.com'],
            [
                'name' => 'Atasan Manager',
                'unit_kerja' => 'Management',
                'role' => 'atasan',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@bjb.com'],
            [
                'name' => 'User Karyawan',
                'unit_kerja' => 'PPLG 2',
                'role' => 'user',
                'password' => Hash::make('password'),
            ]
        );
    }
};
