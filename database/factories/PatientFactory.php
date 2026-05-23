<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Otomatis membuat User dengan role patient terlebih dahulu
            'user_id' => User::factory()->create(['role' => 'patient'])->id,
            'medical_insurance_number' => $this->faker->unique()->boolean(80) ? $this->faker->numerify('000#########') : null, // 80% punya BPJS/Asuransi
            'date_of_birth' => $this->faker->date('Y-m-d', '-18 years'), // Minimal umur 18 tahun
            'gender' => $this->faker->randomElement(['male', 'female']),
            'address' => $this->faker->address(),
        ];
    }
}