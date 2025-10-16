<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Categrory;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->email(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'category_id' => Category::pluck('id')->random(),
        ];
    }
}
