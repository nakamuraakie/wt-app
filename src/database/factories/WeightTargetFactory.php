<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WeightTargetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'target_weight' => $this->faker->randomFloat(1, 45, 60), // 45〜60kg
            'user_id' => null, // Seederで上書き
        ];
    }
}
