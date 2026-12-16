<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate eksplisit agar aturan hak akses tidak hanya bergantung pada
        // middleware role dan mudah diperluas (mis. auditor/pimpinan).
        Gate::define('manage-inventory', fn (User $user) => $user->is_active && $user->isAdmin());
        Gate::define('manage-users', fn (User $user) => $user->is_active && $user->isAdmin());
    }
}
