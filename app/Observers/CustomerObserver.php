<?php

namespace App\Observers;

use App\Models\Customer;
use App\Services\ActivityLogger;

class CustomerObserver
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    public function created(Customer $customer): void
    {
        $this->activityLogger->log(
            'created',
            'customers',
            "Customer \"{$customer->name}\" was created",
            $customer
        );
    }

    public function updated(Customer $customer): void
    {
        $this->activityLogger->log(
            'updated',
            'customers',
            "Customer \"{$customer->name}\" was updated",
            $customer,
            ['changes' => $customer->getChanges()]
        );
    }

    public function deleted(Customer $customer): void
    {
        $this->activityLogger->log(
            'deleted',
            'customers',
            "Customer \"{$customer->name}\" was deleted",
            $customer
        );
    }
}
