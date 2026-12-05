<?php

namespace Database\Factories;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Biodata>
 */
class BiodataFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nim' => fake()->unique()->numerify('20########'),
            'nama_lengkap' => fake()->name(),
            'program_studi' => fake()->randomElement(array_keys(Biodata::PROGRAM_STUDI_OPTIONS)),
            'jenis_kelamin' => fake()->randomElement(array_keys(Biodata::JENIS_KELAMIN_OPTIONS)),
            'tanggal_lahir' => fake()->dateTimeBetween('-25 years', '-17 years')->format('Y-m-d'),
            'no_hp' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
            'foto' => null,
        ];
    }
}
