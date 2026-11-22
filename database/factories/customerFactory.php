<?php

namespace Database\Factories;

use App\Models\customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<customer>
 */
class customerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
'name'   =>fake()->word(3,true),
'phone'  =>fake()->word(3,true),
'address'=>fake()->word(3,true) 
        ];
    }
}
