<?php

namespace App\Providers;

use App\Models\{ManpowerRole, Service};
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('admin.partials.pagination');

        // Data every public page needs (footer service list, headline role count).
        View::composer(['layouts.site', 'site.*'], function ($view) {
            static $shared;
            $shared ??= [
                'footerServices' => Service::where('is_active', true)->ordered()->get(['id', 'title', 'slug']),
                'roleCount'      => ManpowerRole::count(),
            ];
            $view->with($shared);
        });
    }
}
