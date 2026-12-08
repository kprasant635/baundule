<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest',
        'title' => 'Title',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'rating' => 'Top rated',
    ];

    public function index(Request $request)
    {
        $maxPrice = (int) ceil((float) Tour::active()->max('price')) ?: 1000;

        $query = Tour::active()->withRating()->with('destination');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('location', 'like', "%$q%")
                ->orWhereHas('destination', fn ($d) => $d->where('name', 'like', "%$q%")));
        }
        if (in_array($request->query('kind'), ['tour', 'activity'], true)) {
            $query->where('kind', $request->query('kind'));
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->query('price_min'));
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->query('price_max'));
        }
        $cats = array_filter((array) $request->query('categories', []));
        if ($request->filled('type')) {
            $cats[] = $request->query('type');
        }
        if ($cats) {
            $query->whereHas('categories', fn ($c) => $c->whereIn('slug', $cats));
        }
        $dests = array_filter((array) $request->query('destinations', []));
        if ($request->filled('destination')) {
            $dests[] = $request->query('destination');
        }
        if ($dests) {
            $query->whereHas('destination', fn ($d) => $d->whereIn('slug', $dests));
        }
        if ($request->filled('guests') && (int) $request->query('guests') > 0) {
            $query->where(fn ($w) => $w->whereNull('max_people')->orWhere('max_people', '>=', (int) $request->query('guests')));
        }
        if ($request->filled('rating')) {
            $query->whereRaw('(select avg(rating) from reviews where reviews.tour_id = tours.id and reviews.is_approved = 1) >= ?', [(int) $request->query('rating')]);
        }

        match ($request->query('sort', 'newest')) {
            'title' => $query->orderBy('title'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->latest(),
        };

        $tours = $query->paginate(9)->withQueryString();

        return view('tours.index', [
            'tours' => $tours,
            'maxPrice' => $maxPrice,
            'categories' => TourCategory::where('is_active', true)->orderBy('sort_order')->get(),
            'destinationGroups' => Destination::active()->get()->groupBy(fn ($d) => $d->continent ?: 'Other'),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Tour $tour)
    {
        abort_unless($tour->is_active, 404);
        $tour->load(['destination', 'categories']);

        $reviews = $tour->approvedReviews()->latest()->get();
        $aspects = collect(Review::ASPECTS)->map(fn ($label, $key) => [
            'label' => $label,
            'value' => round((float) $reviews->avg($key), 1),
        ]);

        $related = Tour::active()->withRating()->whereKeyNot($tour->id)
            ->where(fn ($q) => $q->where('destination_id', $tour->destination_id)
                ->orWhereHas('categories', fn ($c) => $c->whereIn('tour_categories.id', $tour->categories->pluck('id'))))
            ->take(8)->get();
        if ($related->count() < 4) {
            $related = $related->merge(Tour::active()->withRating()->whereKeyNot($tour->id)->whereNotIn('id', $related->pluck('id'))->take(4 - $related->count())->get());
        }

        return view('tours.show', compact('tour', 'reviews', 'aspects', 'related'));
    }

    public function review(Request $request, Tour $tour)
    {
        $rules = ['name' => 'required|max:120', 'email' => 'required|email|max:190', 'comment' => 'required|max:3000'];
        foreach (array_keys(Review::ASPECTS) as $k) {
            $rules[$k] = 'required|integer|between:1,5';
        }
        $data = $request->validateWithBag('review', $rules, [], array_map('strtolower', Review::ASPECTS));

        $review = new Review($data);
        $review->tour_id = $tour->id;
        $review->user_id = $request->user()?->id;
        $review->rating = Review::averageOf($review);
        $review->is_approved = false;
        $review->save();

        return back()->with('success', 'Thank you! Your review has been submitted and will appear once approved.');
    }

    public function wishlist(Request $request, Tour $tour)
    {
        $user = $request->user();
        $added = ! $user->wishlist()->whereKey($tour->id)->exists();
        $added ? $user->wishlist()->attach($tour->id) : $user->wishlist()->detach($tour->id);

        if ($request->expectsJson()) {
            return response()->json(['added' => $added]);
        }

        return back()->with('success', $added ? 'Added to your wishlist.' : 'Removed from your wishlist.');
    }
}
