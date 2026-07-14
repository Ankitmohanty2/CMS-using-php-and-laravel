<?php

namespace Database\Factories;

use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $name = IndianFaker::name();

        return [
            'name' => $name,
            'email' => IndianFaker::email($name),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'phone' => IndianFaker::phone(),
            'avatar' => null,
            'status' => 'active',
            'date_of_birth' => fake()->optional(0.4)->dateTimeBetween('-50 years', '-22 years'),
            'address' => IndianFaker::address(),
            'last_login_at' => fake()->optional(0.6)->dateTimeBetween('-30 days'),
            'last_login_ip' => fake()->optional(0.6)->ipv4(),
            'two_factor_enabled' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
