<?php

namespace App\Providers;

use App\Enums\ReservationStatus;
use App\Models\ContactMessage;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        Gate::define('access-admin', fn (User $user) => $user->isAdmin());

        Paginator::defaultView('components.pagination');

        View::composer(['components.*', 'site.*', 'admin.*', 'auth.*', 'errors.*'], function ($view) {
            $view->with('settings', Setting::allSettings());
        });

        View::composer('components.layouts.admin', function ($view) {
            $view->with('adminCounters', [
                'pendingReservations' => Reservation::status(ReservationStatus::Pending)->count(),
                'unreadMessages' => ContactMessage::unread()->count(),
            ]);
        });
    }
}
