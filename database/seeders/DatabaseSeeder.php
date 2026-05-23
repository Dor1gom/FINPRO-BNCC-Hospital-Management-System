<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Hospital',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        Doctor::factory()->count(5)->create();
        Patient::factory()->count(10)->create();
    }
}