<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use App\Models\Country;
use App\Models\State;
use App\Models\City;

use App\Policies\CountryPolicy;
use App\Policies\StatePolicy;
use App\Policies\CityPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Country::class => CountryPolicy::class,
        State::class => StatePolicy::class,
        City::class => CityPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
