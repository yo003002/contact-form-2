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
            'category' => $this->faker->randomElement([
                "1. 商品のお届けについて",
                "2. 商品の交換について",
                "3. 商品トラブル",
                "4. ショップへのお問い合わせ",
                "5. その他",
            ]),
            'detail' => $this->faker->realText(50),
        ];
    }
}
