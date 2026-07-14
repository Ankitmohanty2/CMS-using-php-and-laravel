<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    public function definition(): array
    {
        $first = IndianFaker::firstName();
        $last = IndianFaker::lastName();

        return [
            'first_name' => $first,
            'last_name' => $last,
            'email' => IndianFaker::email($first.' '.$last),
            'phone' => IndianFaker::phone(),
            'department' => IndianFaker::department(),
            'designation' => IndianFaker::designation(),
            'is_primary' => false,
            'contactable_type' => Company::class,
            'contactable_id' => Company::factory(),
            'notes' => fake()->boolean(30) ? IndianFaker::customerNote() : null,
            'created_by' => User::factory(),
        ];
    }

    public function primary(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_primary' => true,
        ]);
    }

    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'contactable_type' => Company::class,
            'contactable_id' => $company->id,
        ]);
    }

    public function forCustomer(Customer $customer): static
    {
        return $this->state(fn (array $attributes) => [
            'contactable_type' => Customer::class,
            'contactable_id' => $customer->id,
        ]);
    }
}
