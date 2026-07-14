<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([
            'new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won', 'lost',
        ]);
        $name = IndianFaker::name();
        $company = IndianFaker::company();

        return [
            'title' => fake()->randomElement([
                'CRM Software Enquiry',
                'ERP Implementation Lead',
                'Website Development Requirement',
                'Digital Marketing Proposal',
                'Cloud Migration Discussion',
                'Staffing Requirement',
                'Product Demo Request',
                'Annual Maintenance Contract',
                'Bulk Order Enquiry',
                'Partnership Opportunity',
            ]),
            'name' => $name,
            'email' => IndianFaker::email($name),
            'phone' => IndianFaker::phone(),
            'company_name' => $company,
            'customer_id' => null,
            'company_id' => Company::factory(),
            'source' => fake()->randomElement([
                'website', 'facebook', 'instagram', 'linkedin',
                'referral', 'advertisement', 'walk_in', 'email', 'phone',
            ]),
            'status' => $status,
            'score' => fake()->numberBetween(0, 100),
            'estimated_value' => fake()->randomFloat(2, 25000, 2500000),
            'owner_id' => User::factory(),
            'notes' => fake()->boolean(50) ? IndianFaker::leadNote() : null,
            'follow_up_date' => fake()->optional(0.6)->dateTimeBetween('now', '+60 days'),
            'converted_at' => $status === 'won' ? fake()->dateTimeBetween('-30 days') : null,
            'created_by' => User::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Lead $lead) {
            $userId = $lead->owner_id ?? $lead->created_by;

            LeadActivity::create([
                'lead_id' => $lead->id,
                'user_id' => $userId,
                'type' => 'note',
                'subject' => 'Lead created',
                'description' => 'Lead was added to the pipeline.',
            ]);

            if (fake()->boolean(60)) {
                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'user_id' => $userId,
                    'type' => fake()->randomElement(['call', 'email', 'meeting', 'note']),
                    'subject' => fake()->randomElement([
                        'Follow-up call done',
                        'Sent quotation on email',
                        'Client meeting scheduled',
                        'Requirement discussion completed',
                    ]),
                    'description' => IndianFaker::activityDescription(),
                ]);
            }
        });
    }

    public function newLead(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'new',
            'converted_at' => null,
        ]);
    }

    public function qualified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'qualified',
            'score' => fake()->numberBetween(60, 90),
        ]);
    }

    public function won(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'won',
            'converted_at' => fake()->dateTimeBetween('-30 days'),
        ]);
    }

    public function lost(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'lost',
            'converted_at' => null,
        ]);
    }

    public function forCustomer(Customer $customer): static
    {
        return $this->state(fn (array $attributes) => [
            'customer_id' => $customer->id,
            'company_id' => $customer->company_id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
        ]);
    }
}
