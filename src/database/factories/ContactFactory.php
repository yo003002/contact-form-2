<?php

namespace Database\Factories;

use App\Models\contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            //
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
            'gender' => $this->faker->randomElement(['男性', '女性', 'その他']),
            'email' => $this->faker->unique()->email(),
            'tel' => $this->faker->numerify('0##-####-####'),
            'address'    => $this->faker->address(),
            'category_id' => $this->faker->numberBetween(1, 5),
            'detail' => $this->faker->realText(50),
        ];
    }
}
