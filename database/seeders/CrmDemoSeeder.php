<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class CrmDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@crm.com')->firstOrFail();
        $manager = User::query()->where('email', 'manager@crm.com')->firstOrFail();
        $sales = User::query()->where('email', 'sales@crm.com')->firstOrFail();
        $support = User::query()->where('email', 'support@crm.com')->firstOrFail();

        $teamUsers = collect([$admin, $manager, $sales, $support]);

        $companies = Company::factory(10)
            ->active()
            ->create(['created_by' => $admin->id]);

        $customers = collect();

        foreach (range(1, 20) as $index) {
            $customers->push(
                Customer::factory()
                    ->forCompany($companies->random())
                    ->create([
                        'assigned_to' => $teamUsers->random()->id,
                        'created_by' => $admin->id,
                        'status' => $index <= 15 ? 'active' : 'prospect',
                    ])
            );
        }

        foreach ($companies->random(6) as $company) {
            Contact::factory()
                ->forCompany($company)
                ->primary()
                ->create(['created_by' => $admin->id]);

            Contact::factory()
                ->count(fake()->numberBetween(1, 2))
                ->forCompany($company)
                ->create(['created_by' => $teamUsers->random()->id]);
        }

        foreach ($customers->random(8) as $customer) {
            Contact::factory()
                ->forCustomer($customer)
                ->create(['created_by' => $customer->assigned_to ?? $admin->id]);
        }

        $leads = collect();

        foreach (range(1, 30) as $index) {
            $customer = $index <= 15 ? $customers->random() : null;
            $owner = $teamUsers->random();

            $factory = Lead::factory()
                ->state([
                    'owner_id' => $owner->id,
                    'created_by' => $owner->id,
                    'company_id' => $customer?->company_id ?? $companies->random()->id,
                ]);

            if ($index <= 8) {
                $factory = $factory->newLead();
            } elseif ($index <= 16) {
                $factory = $factory->qualified();
            } elseif ($index <= 22) {
                $factory = $factory->won();
            } elseif ($index <= 26) {
                $factory = $factory->lost();
            }

            if ($customer) {
                $factory = $factory->forCustomer($customer);
            }

            $leads->push($factory->create());
        }

        $deals = collect();

        foreach (range(1, 15) as $index) {
            $lead = $index <= 10 ? $leads->where('status', 'won')->random() : null;
            $customer = $lead?->customer ?? $customers->random();
            $owner = $teamUsers->random();

            $factory = Deal::factory()
                ->state([
                    'customer_id' => $customer->id,
                    'company_id' => $customer->company_id,
                    'owner_id' => $owner->id,
                    'created_by' => $owner->id,
                ]);

            if ($lead) {
                $factory = $factory->forLead($lead);
            }

            if ($index <= 4) {
                $factory = $factory->stage('negotiation');
            } elseif ($index <= 8) {
                $factory = $factory->won();
            } elseif ($index <= 10) {
                $factory = $factory->lost();
            }

            $deals->push($factory->create());
        }

        foreach (range(1, 20) as $index) {
            $assignee = $teamUsers->random();
            $creator = $teamUsers->random();

            $factory = Task::factory()
                ->state([
                    'assigned_to' => $assignee->id,
                    'created_by' => $creator->id,
                ]);

            if ($index <= 6) {
                $factory = $factory->pending();
            } elseif ($index <= 12) {
                $factory = $factory->inProgress();
            } elseif ($index <= 17) {
                $factory = $factory->completed();
            }

            if ($index <= 8) {
                $factory = $factory->forLead($leads->random());
            } elseif ($index <= 14) {
                $factory = $factory->forDeal($deals->random());
            } else {
                $factory = $factory->forCustomer($customers->random());
            }

            if ($index % 5 === 0) {
                $factory = $factory->urgent();
            }

            $factory->create();
        }

        foreach (range(1, 10) as $index) {
            $organizer = $teamUsers->random();

            $factory = Meeting::factory()
                ->state([
                    'organizer_id' => $organizer->id,
                    'created_by' => $organizer->id,
                ]);

            if ($index <= 6) {
                $factory = $factory->scheduled();
            } else {
                $factory = $factory->completed();
            }

            if ($index <= 4) {
                $factory = $factory->forCustomer($customers->random());
            } elseif ($index <= 7) {
                $factory = $factory->forLead($leads->random());
            } else {
                $factory = $factory->forDeal($deals->random());
            }

            $meeting = $factory->create();

            $meeting->attendees()->syncWithoutDetaching(
                $teamUsers->random(fake()->numberBetween(1, 3))->pluck('id')->all()
            );
        }

        foreach ($leads->random(12) as $lead) {
            Note::factory()
                ->forLead($lead)
                ->create();
        }

        foreach ($deals->random(8) as $deal) {
            Note::factory()
                ->forDeal($deal)
                ->create();
        }

        foreach ($customers->random(6) as $customer) {
            Note::factory()
                ->forCustomer($customer)
                ->create();
        }

        foreach ($companies->random(4) as $company) {
            Note::factory()
                ->forCompany($company, $admin)
                ->create();
        }
    }
}
