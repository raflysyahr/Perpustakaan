<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

        Blade::if('assetOnline', function () {
            return config('asset.mode') === 'online';
        });

        Blade::if('assetOffline', function () {
            return config('asset.mode') === 'offline';
        });

        Blade::component(\App\View\Components\Inputs\Wrapper::class, 'inputs.wrapper');
        Blade::component(\App\View\Components\Inputs\Label::class, 'inputs.label');
        Blade::component(\App\View\Components\Inputs\Text::class, 'inputs.text');
        Blade::component(\App\View\Components\Inputs\Select::class, 'inputs.select');
        Blade::component(\App\View\Components\Inputs\Textarea::class, 'inputs.textarea');

        if (!app()->environment('testing')) {
            View::composer('*', function ($view) {
                if (auth()->check()) {
                    $pendingRequests = \App\Models\LoanRequest::where('status', 'pending')->count();
                    $overdueCount = \App\Models\BookLoan::where('status', 'overdue')->count();
                    $view->with([
                        'globalPendingRequests' => $pendingRequests,
                        'globalOverdueCount'    => $overdueCount,
                    ]);
                }
            });
        }
    }
}