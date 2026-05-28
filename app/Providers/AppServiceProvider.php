<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;
use App\Models\LoanRequest;
use App\Models\BookLoan;
use App\Models\Booking;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {

        View::composer('layouts.admin', function ($view) {
            $view->with([
                'pendingCount'     => LoanRequest::where('status', 'pending')->count(),
                'activeLoansCount' => BookLoan::whereIn('status', ['active', 'overdue'])->count(),
                'bookingCount'     => Booking::whereIn('status', ['waiting', 'active'])->count(),
                // Catatan: booking 'pending' tidak ada di model — disesuaikan
                // dengan query yang sudah ada di AdminController::dashboard()
                // yaitu 'waiting' + 'active'. Sesuaikan jika berbeda.
            ]);
        });



        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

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
