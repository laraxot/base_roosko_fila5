<?php

declare(strict_types=1);

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\User\Models\Profile;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->randomElement(['NomeTestUno', 'NomeTestDue', 'NomeTestTre']),
            'last_name' => $this->faker->randomElement(['CognomeTestUno', 'CognomeTestDue', 'CognomeTestTre']),
            'user_name' => 'utente.test.'.$this->faker->unique()->randomNumber(6),
            'email' => $this->faker->unique()->safeEmail(),
            'bio' => $this->faker->text(200),
            'avatar' => '/avatars/'.$this->faker->word(),
            // Telefono palesemente finto: phoneNumber() genera numeri plausibili (REQ-38, #172).
            'phone' => $this->faker->numerify('+39 000 0000000'),
            // Data fissa di test: una data di nascita generata simula una persona vera (#172).
            'birth_date' => '2000-01-01',
            'status' => 'active',
        ];
    }
}
