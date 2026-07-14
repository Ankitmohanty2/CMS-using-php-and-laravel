<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'in_progress', 'completed', 'cancelled']);

        return [
            'title' => fake()->randomElement([
                'Follow up with client',
                'Send quotation on email',
                'Prepare demo presentation',
                'Update CRM records',
                'Schedule site visit',
                'Collect payment details',
                'Share proposal PDF',
                'Call for requirement confirmation',
                'Coordinate with delivery team',
                'Close pending ticket',
            ]),
            'description' => fake()->boolean(80) ? IndianFaker::description() : null,
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'status' => $status,
            'deadline' => fake()->optional(0.8)->dateTimeBetween('now', '+30 days'),
            'reminder_at' => fake()->optional(0.4)->dateTimeBetween('now', '+14 days'),
            'is_recurring' => false,
            'recurrence_pattern' => null,
            'taskable_type' => null,
            'taskable_id' => null,
            'completed_at' => $status === 'completed' ? fake()->dateTimeBetween('-7 days') : null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'completed_at' => null,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'completed_at' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'completed_at' => fake()->dateTimeBetween('-7 days'),
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'urgent',
        ]);
    }

    public function forLead(Lead $lead): static
    {
        return $this->state(fn (array $attributes) => [
            'taskable_type' => Lead::class,
            'taskable_id' => $lead->id,
            'assigned_to' => $lead->owner_id,
        ]);
    }

    public function forDeal(Deal $deal): static
    {
        return $this->state(fn (array $attributes) => [
            'taskable_type' => Deal::class,
            'taskable_id' => $deal->id,
            'assigned_to' => $deal->owner_id,
        ]);
    }

    public function forCustomer(Customer $customer): static
    {
        return $this->state(fn (array $attributes) => [
            'taskable_type' => Customer::class,
            'taskable_id' => $customer->id,
            'assigned_to' => $customer->assigned_to,
        ]);
    }
}
