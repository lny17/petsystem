<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Observers\AppointmentObserver;
use App\Observers\PetObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Appointment::observe(AppointmentObserver::class);
        Pet::observe(PetObserver::class);
    }
}
