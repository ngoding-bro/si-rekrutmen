<?php

namespace Database\Factories;

use App\Models\Pelamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/** Cetakan data pelamar palsu (nama, email, telepon Indonesia) memakai Faker. */
class PelamarFactory extends Factory
{
    protected $model = Pelamar::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama' => $faker->name(),
            'email' => $faker->unique()->safeEmail(),
            'telepon' => '08' . $faker->numerify('##########'),
            'tanggal_lahir' => $faker->dateTimeBetween('-35 years', '-21 years')->format('Y-m-d'),
            'alamat' => $faker->city() . ', Jawa Timur',
            'pendidikan' => $faker->randomElement(array_keys(Pelamar::PENDIDIKAN)),
        ];
    }

    // "State": variasi khusus. Pemakaian: Pelamar::factory()->sarjana()->create()
    public function sarjana(): static
    {
        return $this->state(fn () => ['pendidikan' => 'S1']);
    }
}
