<?php

namespace App\Providers;

use App\Repositories\CompanyRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\DealRepository;
use App\Repositories\LeadRepository;
use App\Repositories\MeetingRepository;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * @var array<int, class-string>
     */
    public array $singletons = [
        CustomerRepository::class,
        LeadRepository::class,
        DealRepository::class,
        CompanyRepository::class,
        TaskRepository::class,
        MeetingRepository::class,
        UserRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
