<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stage = fake()->randomElement([
            'new', 'qualified', 'proposal', 'negotiation', 'won', 'lost',
        ]);

        $probabilityMap = [
            'new' => 10,
            'qualified' => 30,
            'proposal' => 50,
            'negotiation' => 75,
            'won' => 100,
            'lost' => 0,
        ];

        return [
            'title' => fake()->randomElement([
                'Annual Software License Deal',
                'ERP Implementation Contract',
                'Digital Marketing Retainer',
                'Cloud Hosting Package',
                'Staff Augmentation Deal',
                'Website Redesign Project',
                'AMC Renewal Deal',
                'Bulk Hardware Supply',
                'Training & Support Package',
                'Mobile App Development Deal',
            ]),
            'customer_id' => Customer::factory(),
            'company_id' => Company::factory(),
            'lead_id' => null,
            'owner_id' => User::factory(),
            'stage' => $stage,
            'expected_revenue' => fake()->randomFloat(2, 5000, 1000000),
            'probability' => $probabilityMap[$stage] ?? fake()->numberBetween(10, 90),
            'closing_date' => fake()->dateTimeBetween('now', '+90 days'),
            'description' => fake()->boolean(70) ? IndianFaker::description() : null,
            'pipeline_order' => fake()->numberBetween(0, 100),
            'won_at' => $stage === 'won' ? fake()->dateTimeBetween('-30 days') : null,
            'lost_at' => $stage === 'lost' ? fake()->dateTimeBetween('-30 days') : null,
            'lost_reason' => $stage === 'lost' ? IndianFaker::lostReason() : null,
            'created_by' => User::factory(),
        ];
    }

    public function stage(string $stage): static
    {
        return $this->state(fn (array $attributes) => [
            'stage' => $stage,
            'won_at' => $stage === 'won' ? fake()->dateTimeBetween('-30 days') : null,
            'lost_at' => $stage === 'lost' ? fake()->dateTimeBetween('-30 days') : null,
            'lost_reason' => $stage === 'lost' ? IndianFaker::lostReason() : null,
            'probability' => match ($stage) {
                'new' => 10,
                'qualified' => 30,
                'proposal' => 50,
                'negotiation' => 75,
                'won' => 100,
                'lost' => 0,
                default => 50,
            },
        ]);
    }

    public function won(): static
    {
        return $this->stage('won');
    }

    public function lost(): static
    {
        return $this->stage('lost');
    }

    public function forLead(Lead $lead): static
    {
        return $this->state(fn (array $attributes) => [
            'lead_id' => $lead->id,
            'customer_id' => $lead->customer_id,
            'company_id' => $lead->company_id,
            'owner_id' => $lead->owner_id,
            'title' => $lead->title,
        ]);
    }
}
