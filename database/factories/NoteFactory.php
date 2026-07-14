<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Note;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => IndianFaker::noteTitle(),
            'content' => IndianFaker::noteContent(),
            'is_private' => fake()->boolean(30),
            'user_id' => User::factory(),
            'notable_type' => null,
            'notable_id' => null,
        ];
    }

    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_private' => true,
        ]);
    }

    public function public(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_private' => false,
        ]);
    }

    public function forLead(Lead $lead, ?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'notable_type' => Lead::class,
            'notable_id' => $lead->id,
            'user_id' => $user?->id ?? $lead->owner_id ?? $lead->created_by,
        ]);
    }

    public function forDeal(Deal $deal, ?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'notable_type' => Deal::class,
            'notable_id' => $deal->id,
            'user_id' => $user?->id ?? $deal->owner_id ?? $deal->created_by,
        ]);
    }

    public function forCustomer(Customer $customer, ?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'notable_type' => Customer::class,
            'notable_id' => $customer->id,
            'user_id' => $user?->id ?? $customer->assigned_to ?? $customer->created_by,
        ]);
    }

    public function forCompany(Company $company, ?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'notable_type' => Company::class,
            'notable_id' => $company->id,
            'user_id' => $user?->id ?? $company->created_by,
        ]);
    }
}
