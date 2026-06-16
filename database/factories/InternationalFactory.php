<?php

namespace Database\Factories;
use App\Models\International;
use Illuminate\Database\Eloquent\Factories\Factory;

class InternationalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    protected $model = International::class;
    public function definition()
    {
        return [
            'parcel_number' => $this->faker->unique()->randomNumber(5) * 100000 + $this->faker->numberBetween(0, 99999),
            'courier_company' => $this->faker->company,
            'firm_name' => $this->faker->company,
            'city' => $this->faker->city,
            'country' => $this->faker->country,
            'sender_name' => $this->faker->name,
            'sender_address' => $this->faker->address,
            'receiver_name' => $this->faker->name,
            'receiver_address' => $this->faker->address,
            'item_details' => $this->faker->paragraph,
            'courier_date' => $this->faker->date(),
            'is_delivery' => $this->faker->boolean,
        ];
    }
}
