<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'nisn' => $this->faker->unique()->numberBetween(1000000000, 9999999999),
            'name' => $this->faker->name(),
            'address' => $this->faker->address(),
            'birth_place' => $this->faker->city(),
            'birth_date' => $this->faker->date(),
            'kelas' => $this->faker->randomElement(['X', 'XI', 'XII']),
            'asal_daerah' => $this->faker->city(),
            'status_santri' => $this->faker->randomElement(['aktif', 'tidak aktif']),
        ];
    }
}
