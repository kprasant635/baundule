<?php

namespace App\Providers;

use App\Models\Destination;
use App\Models\Page;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::defaultView('partials.pagination');

        // Tours the signed-in user has saved, for the heart buttons on tour cards.
        View::composer('partials.tour-card', function ($view) {
            static $ids = null;
            $ids ??= auth()->check() ? auth()->user()->wishlist()->pluck('tours.id')->all() : [];
            $view->with('wishIds', $ids);
        });

        // Shared data for the public header and footer.
        View::composer('layouts.app', function ($view) {
            static $shared = null;
            if ($shared === null) {
                $ready = Schema::hasTable('pages');
                $shared = [
                    'menuPages' => $ready ? Page::where('is_active', true)->where('show_in_menu', true)->orderBy('sort_order')->get(['title', 'slug']) : collect(),
                    'footerDestinations' => $ready ? Destination::active()->where('is_featured', true)->take(8)->get(['name', 'slug']) : collect(),
                ];
            }
            $view->with($shared);
        });
    }
}
