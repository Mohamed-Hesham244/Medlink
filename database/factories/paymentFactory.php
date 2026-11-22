<?php

namespace Database\Factories;

use App\Models\payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<payment>
 */
class paymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
'money'=>fake()->numberBetween(0,10000),
'type'=>fake()->randomElement(['pay','Recieve']),
'customer_id'=>\App\Models\customer::inRandomOrder()->value('id'),
'user_id'=>\App\Models\User::inRandomOrder()->value('id')
        ];
    }
}
