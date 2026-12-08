<?php

namespace App\Admin;

class ResourceRegistry
{
    /** slug => Resource class. Order here is the sidebar order within each group. */
    public static function all(): array
    {
        return [
            'tours' => Resources\TourResource::class,
            'destinations' => Resources\DestinationResource::class,
            'tour-categories' => Resources\TourCategoryResource::class,
            'bookings' => Resources\BookingResource::class,
            'reviews' => Resources\ReviewResource::class,
            'posts' => Resources\PostResource::class,
            'blog-categories' => Resources\BlogCategoryResource::class,
            'comments' => Resources\CommentResource::class,
            'pages' => Resources\PageResource::class,
            'features' => Resources\FeatureResource::class,
            'team-members' => Resources\TeamMemberResource::class,
            'testimonials' => Resources\TestimonialResource::class,
            'partners' => Resources\PartnerResource::class,
            'messages' => Resources\ContactMessageResource::class,
            'subscribers' => Resources\SubscriberResource::class,
            'users' => Resources\UserResource::class,
        ];
    }

    /** Sidebar groups: label => [slugs] */
    public static function menu(): array
    {
        return [
            'Travel' => ['tours', 'destinations', 'tour-categories', 'bookings', 'reviews'],
            'Blog' => ['posts', 'blog-categories', 'comments'],
            'Content' => ['pages', 'features', 'team-members', 'testimonials', 'partners'],
            'Audience' => ['messages', 'subscribers', 'users'],
        ];
    }

    public static function find(string $slug): string
    {
        $class = static::all()[$slug] ?? null;
        abort_unless($class, 404);

        return $class;
    }
}
