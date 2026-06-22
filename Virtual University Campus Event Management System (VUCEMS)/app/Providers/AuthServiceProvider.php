<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Policies\EventPolicy;
use App\Policies\RegistrationPolicy;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Event::class => EventPolicy::class,
        Registration::class => RegistrationPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define a gate for admin access
        Gate::define('access-admin', function (User $user) {
            return $user->isAdmin();
        });

        // Define a gate for organizer access (includes admin)
        Gate::define('access-organizer', function (User $user) {
            return $user->isOrganizer() || $user->isAdmin();
        });

        // Define a gate for managing events
        Gate::define('manage-events', function (User $user) {
            return $user->isOrganizer() || $user->isAdmin();
        });
    }
}
