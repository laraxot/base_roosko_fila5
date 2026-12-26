<?php

declare(strict_types=1);

namespace Modules\User\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\User\Models\PersonalAccessToken;
use Modules\Xot\Datas\XotData;

/**
 * @extends Factory<PersonalAccessToken>
 */
class PersonalAccessTokenFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = PersonalAccessToken::class;

    /**
     * Define the model's default state.
     */
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // classe utente del progetto; la riga la crea la factory del modulo (stessa tabella `users`)
            'tokenable_type' => XotData::make()->getUserClass(),
            'tokenable_id' => UserFactory::new(),
            'name' => $this->faker->words(2, true),
            'token' => hash('sha256', Str::random(40)),
            'abilities' => ['*'],
            'expires_at' => $this->faker->optional()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
