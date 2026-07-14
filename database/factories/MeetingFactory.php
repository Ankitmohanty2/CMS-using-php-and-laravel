<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\User;
use Database\Support\IndianFaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meeting>
 */
class MeetingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('now', '+30 days');
        $endsAt = (clone $startsAt)->modify('+'.fake()->numberBetween(30, 120).' minutes');

        return [
            'title' => fake()->randomElement([
                'Client discovery call',
                'Product demo meeting',
                'Proposal discussion',
                'Kick-off meeting',
                'Weekly sales sync',
                'Contract negotiation',
                'Support review call',
                'Onboarding session',
            ]),
            'description' => fake()->boolean(70) ? IndianFaker::description() : null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'location' => fake()->optional(0.5)->randomElement([
                'Andheri Office, Mumbai', 'Koramangala Office, Bengaluru', 'Conference Room A',
                'Conference Room B', 'Virtual - Google Meet', 'Client Office Visit',
            ]),
            'google_meet_link' => fake()->optional(0.4)->url(),
            'zoom_link' => fake()->optional(0.3)->url(),
            'status' => fake()->randomElement(['scheduled', 'completed', 'cancelled']),
            'reminder_at' => fake()->optional(0.5)->dateTimeBetween('now', $startsAt),
            'organizer_id' => User::factory(),
            'meetingable_type' => null,
            'meetingable_id' => null,
            'created_by' => User::factory(),
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'scheduled',
            'starts_at' => fake()->dateTimeBetween('now', '+30 days'),
        ]);
    }

    public function completed(): static
    {
        $startsAt = fake()->dateTimeBetween('-30 days', '-1 day');

        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+60 minutes'),
        ]);
    }

    public function forCustomer(Customer $customer): static
    {
        return $this->state(fn (array $attributes) => [
            'meetingable_type' => Customer::class,
            'meetingable_id' => $customer->id,
        ]);
    }

    public function forLead(Lead $lead): static
    {
        return $this->state(fn (array $attributes) => [
            'meetingable_type' => Lead::class,
            'meetingable_id' => $lead->id,
            'organizer_id' => $lead->owner_id,
        ]);
    }

    public function forDeal(Deal $deal): static
    {
        return $this->state(fn (array $attributes) => [
            'meetingable_type' => Deal::class,
            'meetingable_id' => $deal->id,
            'organizer_id' => $deal->owner_id,
        ]);
    }
}
