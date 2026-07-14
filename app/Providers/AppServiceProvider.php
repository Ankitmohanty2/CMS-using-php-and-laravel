<?php

namespace App\Providers;

use App\Models\Attachment;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Observers\CustomerObserver;
use App\Observers\DealObserver;
use App\Observers\LeadObserver;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('file', fn (string $value) => Attachment::query()->findOrFail($value));

        Customer::observe(CustomerObserver::class);
        Lead::observe(LeadObserver::class);
        Deal::observe(DealObserver::class);
    }
}
