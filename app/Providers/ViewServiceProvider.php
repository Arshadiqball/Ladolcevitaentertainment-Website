<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\EventCategory;
use App\Models\Venue;
class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
   public function boot(): void
    {
        // Share data with all views
        View::composer('*', function ($view) {
            // Current year for footer
            $view->with('currentYear', date('Y'));
        });

        // Share event categories with specific views
        View::composer(['components.header', 'pages.events.*'], function ($view) {
            $eventCategories = EventCategory::active()
                ->orderBy('name')
                ->get();

            $view->with('eventCategories', $eventCategories);
        });

        // Share popular venues
        View::composer('components.footer', function ($view) {
            $popularVenues = Venue::active()
                ->withCount('events')
                ->orderByDesc('events_count')
                ->take(6)
                ->get();

            $view->with('popularVenues', $popularVenues);
        });
    }
}
