<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Post;
use App\Models\Review;
use App\Models\Subscriber;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            ['label' => 'Revenue (confirmed + completed)', 'value' => money(Booking::whereIn('status', ['confirmed', 'completed'])->sum('total')), 'url' => route('admin.resource.index', 'bookings')],
            ['label' => 'Bookings', 'value' => Booking::count(), 'url' => route('admin.resource.index', 'bookings')],
            ['label' => 'Pending bookings', 'value' => Booking::where('status', 'pending')->count(), 'url' => route('admin.resource.index', ['bookings', 'filter' => 'pending'])],
            ['label' => 'Tours & activities', 'value' => Tour::count(), 'url' => route('admin.resource.index', 'tours')],
            ['label' => 'Destinations', 'value' => Destination::count(), 'url' => route('admin.resource.index', 'destinations')],
            ['label' => 'Customers', 'value' => User::where('role', 'customer')->count(), 'url' => route('admin.resource.index', ['users', 'filter' => 'customer'])],
            ['label' => 'Blog posts', 'value' => Post::count(), 'url' => route('admin.resource.index', 'posts')],
            ['label' => 'Subscribers', 'value' => Subscriber::count(), 'url' => route('admin.resource.index', 'subscribers')],
        ];

        $todo = [
            ['label' => 'Unread messages', 'count' => ContactMessage::where('is_read', false)->count(), 'url' => route('admin.resource.index', ['messages', 'filter' => '0'])],
            ['label' => 'Reviews awaiting approval', 'count' => Review::where('is_approved', false)->count(), 'url' => route('admin.resource.index', ['reviews', 'filter' => '0'])],
            ['label' => 'Comments awaiting approval', 'count' => Comment::where('is_approved', false)->count(), 'url' => route('admin.resource.index', ['comments', 'filter' => '0'])],
        ];

        // Bookings per day for the last 14 days
        $from = Carbon::today()->subDays(13);
        $counts = Booking::where('created_at', '>=', $from)->get(['created_at'])
            ->groupBy(fn ($b) => $b->created_at->toDateString())->map->count();
        $chart = collect(range(0, 13))->map(function ($i) use ($from, $counts) {
            $d = $from->copy()->addDays($i);

            return ['label' => $d->format('M j'), 'value' => $counts[$d->toDateString()] ?? 0];
        });

        $recent = Booking::with('tour')->latest()->take(8)->get();
        $topTours = Tour::withCount('bookings')->orderByDesc('bookings_count')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'todo', 'chart', 'recent', 'topTours'));
    }
}
