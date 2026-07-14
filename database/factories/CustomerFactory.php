<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Customer;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $name = IndianFaker::name();

        return [
            'name' => $name,
            'email' => IndianFaker::email($name),
            'phone' => IndianFaker::phone(),
            'company_id' => Company::factory(),
            'website' => fake()->optional(0.3)->url(),
            'industry' => IndianFaker::industry(),
            'country' => 'India',
            'city' => IndianFaker::city(),
            'address' => IndianFaker::address(),
            'status' => fake()->randomElement(['active', 'inactive', 'prospect']),
            'source' => fake()->randomElement([
                'website', 'facebook', 'instagram', 'linkedin',
                'referral', 'advertisement', 'walk_in', 'email', 'phone',
            ]),
            'assigned_to' => User::factory(),
            'notes' => fake()->boolean(40) ? IndianFaker::customerNote() : null,
            'photo' => null,
            'date_of_birth' => fake()->optional(0.3)->dateTimeBetween('-55 years', '-22 years'),
            'created_by' => User::factory(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function prospect(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'prospect',
        ]);
    }

    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $company->id,
        ]);
    }
}
