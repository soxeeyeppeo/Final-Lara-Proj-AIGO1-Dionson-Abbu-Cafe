<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Only admins may delete any record (books, authors, members, ...).
        // Use @can('delete-records') in Blade and Gate::authorize() in controllers.
        Gate::define('delete-records', fn (User $user) => $user->isAdmin());

        // Only admins may open User Management (see the nav menu and routes/web.php).
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
    }
}
