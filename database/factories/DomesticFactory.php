<?php

namespace Database\Factories;
use App\Models\Domestic;
use Illuminate\Database\Eloquent\Factories\Factory;

class DomesticFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    protected $model = Domestic::class;

    public function definition()
    {
        return [
            'parcel_number' => $this->faker->unique()->randomNumber(5) * 100000 + $this->faker->numberBetween(0, 99999),
            'courier_company' => $this->faker->company,
            'firm_name' => $this->faker->company,
            'address' => $this->faker->streetAddress,
            'city' => $this->faker->city,
            'state' => $this->faker->state,
            'cash_cod' => $this->faker->randomFloat(2, 10, 1000),
            'payment_mode' => $this->faker->randomElement(['Cash', 'Credit Card', 'PayPal']),
            'weight' => $this->faker->numberBetween(1, 10) . ' kg',
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'courier_date' => $this->faker->date(),
            'is_delivery' => $this->faker->boolean,
        ];
    }
}
