<?php

namespace App\Observers;

use App\Models\Deal;
use App\Services\ActivityLogger;

class DealObserver
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    public function created(Deal $deal): void
    {
        $this->activityLogger->log(
            'created',
            'deals',
            "Deal \"{$deal->title}\" was created",
            $deal
        );
    }

    public function updated(Deal $deal): void
    {
        $this->activityLogger->log(
            'updated',
            'deals',
            "Deal \"{$deal->title}\" was updated",
            $deal,
            ['changes' => $deal->getChanges()]
        );
    }

    public function deleted(Deal $deal): void
    {
        $this->activityLogger->log(
            'deleted',
            'deals',
            "Deal \"{$deal->title}\" was deleted",
            $deal
        );
    }
}
