<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Lead;
use App\Observers\LeadObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Lead::observe(LeadObserver::class);

        // Inject pending follow-up counts into every layout render
        View::composer('layouts.app', function ($view) {
            $todayCount   = 0;
            $overdueCount = 0;
            if (Auth::check()) {
                $user  = Auth::user();
                $today = now()->toDateString();
                $query = Lead::query();
                if (!$user->hasRole('Super Admin') && !$user->hasRole('Sales Manager')) {
                    $query->where('assigned_to', $user->id);
                }
                $base = $query->whereNotNull('follow_up_date')
                    ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); });

                $todayCount   = (clone $base)->whereDate('follow_up_date', $today)->count();
                $overdueCount = (clone $base)->whereDate('follow_up_date', '<', $today)->count();
            }
            $view->with('pendingNotificationCount',  $todayCount + $overdueCount);
            $view->with('todayNotificationCount',   $todayCount);
            $view->with('overdueNotificationCount', $overdueCount);
        });
    }
}
