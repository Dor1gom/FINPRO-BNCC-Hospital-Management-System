<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Otomatis membuat User dengan role doctor terlebih dahulu
            'user_id' => User::factory()->create(['role' => 'doctor'])->id,
            'specialization' => $this->faker->randomElement(['Spesialis Anak', 'Spesialis Jantung', 'Dokter Umum', 'Spesialis Mata', 'Spesialis Penyakit Dalam']),
            'license_number' => 'STR-' . $this->faker->unique()->randomNumber(8, true),
            'biography' => $this->faker->paragraph(),
        ];
    }
}