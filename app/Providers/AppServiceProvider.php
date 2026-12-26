<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\JobOpening;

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
        // This shares the variable with 'admin.layout.sidebar' 
    View::composer('admin.layout.sidebar', function ($view) {
        $trashCount = JobOpening::onlyTrashed()->count();
        $view->with('jobTrashCount', $trashCount);
    });
    }
}
