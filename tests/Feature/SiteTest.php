<?php

namespace Tests\Feature;

use App\Admin\ResourceRegistry;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Post;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function admin(): User
    {
        return User::where('role', 'admin')->first();
    }

    public function test_public_pages_render(): void
    {
        $tour = Tour::first();
        $dest = Destination::first();
        $post = Post::first();

        foreach (['/', '/about', '/contact', '/destinations', "/destinations/{$dest->slug}", '/tours',
            '/tours?categories[]=beaches&rating=4&sort=price_desc&price_min=0&price_max=500', "/tours/{$tour->slug}",
            '/blog', '/blog?tag=City', "/blog/{$post->slug}", '/p/faq', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_layout_two_renders(): void
    {
        Setting::create(['key' => 'home_layout', 'value' => '2']);
        Cache::forget('site_settings');

        $this->get('/')->assertOk()->assertSee('theme-blue', false);
    }

    public function test_tour_filters_narrow_results(): void
    {
        $this->get('/tours?price_max=100')->assertOk()
            ->assertSee('Edinburgh Darkside Walking Tour')
            ->assertDontSee('Swiss Alps Grand Rail Journey');
    }

    public function test_guest_can_book_a_tour(): void
    {
        $tour = Tour::where('slug', 'wonders-of-the-west-coast-kimberley')->first();
        $date = now()->addDays(10)->toDateString();

        $this->post("/tours/{$tour->slug}/checkout", ['travel_date' => $date, 'adults' => 2, 'kids' => 1, 'children' => 0])
            ->assertOk()->assertSee('Traveller details');

        $res = $this->post("/tours/{$tour->slug}/book", [
            'travel_date' => $date, 'adults' => 2, 'kids' => 1, 'children' => 0,
            'name' => 'Ada Lovelace', 'email' => 'ada@example.test',
        ]);

        $booking = Booking::where('email', 'ada@example.test')->firstOrFail();
        $res->assertRedirect("/bookings/{$booking->reference}");
        $this->assertEquals(2 * 520 + 390, (float) $booking->total);
        $this->assertSame('pending', $booking->status);
        $this->get("/bookings/{$booking->reference}")->assertOk()->assertSee('Ada Lovelace');
    }

    public function test_invalid_checkout_shows_form_again(): void
    {
        $tour = Tour::first();
        $this->post("/tours/{$tour->slug}/book", [
            'travel_date' => now()->addDay()->toDateString(), 'adults' => 1, 'name' => 'X', 'email' => 'bad',
        ])->assertOk()->assertSee('valid email');
    }

    public function test_booking_page_is_private(): void
    {
        $booking = Booking::first();
        $this->get("/bookings/{$booking->reference}")->assertForbidden();
    }

    public function test_reviews_wait_for_approval(): void
    {
        $tour = Tour::first();
        $this->post("/tours/{$tour->slug}/reviews", [
            'name' => 'Rita', 'email' => 'rita@example.test', 'comment' => 'Lovely trip',
            'services' => 5, 'locations' => 4, 'amenities' => 4, 'prices' => 5, 'comfort' => 2,
        ])->assertRedirect();

        $review = Review::where('email', 'rita@example.test')->first();
        $this->assertFalse($review->is_approved);
        $this->assertEquals(4.0, (float) $review->rating);
    }

    public function test_contact_and_newsletter(): void
    {
        $this->post('/contact', ['name' => 'Bob', 'email' => 'bob@example.test', 'message' => 'Hi'])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['email' => 'bob@example.test']);

        $this->post('/newsletter', ['newsletter_email' => 'News@Example.test'])->assertRedirect();
        $this->assertDatabaseHas('subscribers', ['email' => 'news@example.test']);
    }

    public function test_customer_can_register_and_use_wishlist(): void
    {
        $this->post('/register', ['name' => 'Cara', 'email' => 'cara@example.test', 'password' => 'secret123', 'password_confirmation' => 'secret123'])
            ->assertRedirect('/account');

        $tour = Tour::first();
        $this->postJson("/tours/{$tour->slug}/wishlist")->assertJson(['added' => true]);
        $this->get('/account?tab=wishlist')->assertOk()->assertSee($tour->title);
        $this->postJson("/tours/{$tour->slug}/wishlist")->assertJson(['added' => false]);
    }

    public function test_admin_area_is_restricted(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin')->assertOk();

        foreach (array_keys(ResourceRegistry::all()) as $slug) {
            $this->get("/admin/$slug")->assertOk();
            $this->get("/admin/$slug/export")->assertOk();
            $class = ResourceRegistry::find($slug);
            if ($class::$canCreate) {
                $this->get("/admin/$slug/create")->assertOk();
            }
            if ($first = $class::$model::first()) {
                $this->get("/admin/$slug/{$first->getKey()}/edit")->assertOk();
            }
        }
        foreach (array_keys(config('site.groups')) as $tab) {
            $this->get('/admin/settings?tab='.urlencode($tab))->assertOk();
        }
    }

    public function test_admin_can_create_tour_with_upload(): void
    {
        Storage::fake('public');
        $dest = Destination::first();

        $this->actingAs($this->admin())->post('/admin/tours', [
            'title' => 'Northern Lights Hunt',
            'kind' => 'tour',
            'destination_id' => $dest->id,
            'categories' => ['', '1', '2'],
            'price' => 750,
            'image_file' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            'gallery_files' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            'gallery_keep' => [''],
            'included' => "Guide\nHotel",
            'itinerary' => [['title' => 'Arrive', 'description' => 'Check in'], ['title' => '', 'description' => '']],
            'is_active' => '1',
        ])->assertRedirect();

        $tour = Tour::where('slug', 'northern-lights-hunt')->firstOrFail();
        Storage::disk('public')->assertExists($tour->image);
        $this->assertCount(2, $tour->gallery);
        $this->assertSame(['Guide', 'Hotel'], $tour->included);
        $this->assertCount(1, $tour->itinerary);
        $this->assertCount(2, $tour->categories);
        $this->get('/tours/northern-lights-hunt')->assertOk();

        $this->delete("/admin/tours/{$tour->id}")->assertRedirect('/admin/tours');
        Storage::disk('public')->assertMissing($tour->image);
    }

    public function test_admin_can_update_settings_and_booking_status(): void
    {
        $this->actingAs($this->admin());

        $this->put('/admin/settings', ['tab' => 'General', 'site_name' => 'Wanderly', 'primary_color' => '#123456'])->assertRedirect();
        $this->get('/')->assertSee('Wanderly')->assertSee('#123456');

        $booking = Booking::first();
        $this->put("/admin/bookings/{$booking->id}", array_merge($booking->only(['tour_id', 'name', 'email', 'adults', 'kids', 'children', 'total']), [
            'travel_date' => $booking->travel_date->toDateString(), 'status' => 'confirmed',
        ]))->assertRedirect();
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_admin_bulk_approve_reviews(): void
    {
        $pending = Review::where('is_approved', false)->pluck('id')->all();
        $this->actingAs($this->admin())->post('/admin/reviews/bulk', ['ids' => $pending, 'action' => 'set:is_approved'])->assertRedirect();
        $this->assertSame(0, Review::where('is_approved', false)->count());
    }
}
