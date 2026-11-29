<?php

namespace App\Providers;

use App\Models\Course;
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
        // One rule, defined once and reused everywhere:
        // an admin can manage any course, a user only their own
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->isAdmin() || $user->id === $course->user_id;
        });
    }
}