<?php

namespace Database\Factories;

use App\Models\invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<invoice>
 */
class invoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
'type'=>fake()->randomElement(['sale' , 'buy']),
'total'=>fake()->numberBetween(100 , 1000),
'portal_link'=>fake()->text(20),
'customer_id'=>\App\Models\customer::inRandomOrder()->value('id'),
'user_id'=>\App\Models\User::inRandomOrder()->value('id')
        ];
    }
}
