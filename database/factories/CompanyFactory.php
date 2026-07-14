<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $name = IndianFaker::company();
        $city = IndianFaker::city();

        return [
            'name' => $name,
            'email' => 'info@'.strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', explode(' ', $name)[0])).'.in',
            'phone' => IndianFaker::phone(),
            'website' => 'https://www.'.strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', explode(' ', $name)[0])).'.co.in',
            'industry' => IndianFaker::industry(),
            'employees' => fake()->numberBetween(10, 5000),
            'revenue' => fake()->randomFloat(2, 500000, 500000000),
            'country' => 'India',
            'city' => $city,
            'address' => IndianFaker::address(),
            'logo' => null,
            'description' => fake()->boolean(70) ? IndianFaker::companyDescription() : null,
            'status' => 'active',
            'created_by' => User::factory(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
