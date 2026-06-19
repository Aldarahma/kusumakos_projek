<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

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
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        // Share notification data with all views
        View::composer('*', function ($view) {
            $newNotifCount = 0;
            $recentNotifs = collect();

            if (Auth::check()) {
                $user = Auth::user();

                $query = Notification::query();

                if ($user->role !== 'admin') {
                    $query->where('user_id', $user->id);
                }

                $newNotifCount = (clone $query)->where('is_read', false)->count();
                $recentNotifs = (clone $query)->latest()->take(5)->get();
            }

            $view->with([
                'newNotifCount' => $newNotifCount,
                'recentNotifs' => $recentNotifs,
            ]);
        });
    }
}
