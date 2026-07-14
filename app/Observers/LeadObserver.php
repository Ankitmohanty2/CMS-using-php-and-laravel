<?php

namespace App\Observers;

use App\Models\Lead;
use App\Services\ActivityLogger;

class LeadObserver
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    public function created(Lead $lead): void
    {
        $this->activityLogger->log(
            'created',
            'leads',
            "Lead \"{$lead->title}\" was created",
            $lead
        );
    }

    public function updated(Lead $lead): void
    {
        $this->activityLogger->log(
            'updated',
            'leads',
            "Lead \"{$lead->title}\" was updated",
            $lead,
            ['changes' => $lead->getChanges()]
        );
    }

    public function deleted(Lead $lead): void
    {
        $this->activityLogger->log(
            'deleted',
            'leads',
            "Lead \"{$lead->title}\" was deleted",
            $lead
        );
    }
}
