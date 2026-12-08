<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;

class HomeController extends Controller
{
    public function __invoke()
    {
        $tours = Tour::active()->withRating()->where('kind', 'tour')
            ->orderByDesc('is_featured')->orderBy('sort_order')->latest()->take(8)->get();

        $destinations = Destination::active()->orderByDesc('is_featured')->take(setting('home_layout') === '2' ? 8 : 6)->get();

        $categories = TourCategory::where('is_active', true)->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->addSelect(['min_price' => Tour::selectRaw('min(price)')
                ->join('tour_tour_category as tc', 'tc.tour_id', '=', 'tours.id')
                ->whereColumn('tc.tour_category_id', 'tour_categories.id')])
            ->orderBy('sort_order')->get();

        $testimonials = Testimonial::active()->get();
        $posts = Post::published()->latest('published_at')->take(4)->get();
        $partners = Partner::active()->get();

        $view = setting('home_layout') === '2' ? 'home2' : 'home';

        return view($view, compact('tours', 'destinations', 'categories', 'testimonials', 'posts', 'partners'));
    }
}
