<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'genre' => $this->faker->randomElement(['masculin', 'feminin']),
            'tel' => '+216 ' . $this->faker->numberBetween(20, 99) . ' ' . $this->faker->numerify('### ###'),
            'email' => $this->faker->unique()->safeEmail(),
            'ville' => $this->faker->randomElement(['Tunis', 'Sousse', 'Sfax', 'Monastir', 'Bizerte', 'Gabès','Médenine']),
        ];
    }

}
