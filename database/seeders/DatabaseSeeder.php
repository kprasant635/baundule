<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Feature;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Review;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Demo content so the site looks like the mockups out of the box.
 *
 * Log in to /admin with the admin account below (local/demo only; change the
 * password from Admin → Users before going live):
 *   email:    admin@example.com
 *   password: password
 */
class DatabaseSeeder extends Seeder
{
    private function img(string $id, int $w = 1000): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&q=80&auto=format&fit=crop";
    }

    public function run(): void
    {
        Settings::flush();
        mt_srand(42);

        $admin = User::create([
            'name' => 'Sindy Simmons', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin',
            'avatar' => $this->img('1438761681033-6461ffad8d80', 200),
            'bio' => 'Objectively productivate just in time information with dynamic channels. Energistically exploit seamless growth strategies after 24/7 experiences.',
        ]);
        $customer = User::create(['name' => 'Jonathan Doe', 'email' => 'customer@example.com', 'password' => 'password', 'role' => 'customer']);

        /* ---------- Tour types ---------- */
        $cats = [];
        foreach (['Adventure', 'Beaches', 'Boat Tours', 'City Tours', 'Food', 'Hiking', 'Honeymoon', 'Museum Tours', 'Wildlife', 'Paragliding'] as $i => $name) {
            $icon = ['adventure', 'beach', 'boat', 'city', 'food', 'hiking', 'honeymoon', 'museum', 'wildlife', 'paragliding'][$i];
            $cats[$name] = TourCategory::create(['name' => $name, 'slug' => Str::slug($name), 'icon' => "/images/icons/$icon.svg", 'sort_order' => $i]);
        }

        /* ---------- Destinations ---------- */
        $weather = [['period' => 'Jan - Feb', 'temp' => '12°C - 18°C'], ['period' => 'Mar - Apr', 'temp' => '14°C - 20°C'], ['period' => 'May - Jun', 'temp' => '18°C - 26°C'],
            ['period' => 'Jul - Aug', 'temp' => '22°C - 30°C'], ['period' => 'Sep - Oct', 'temp' => '16°C - 24°C'], ['period' => 'Nov - Dec', 'temp' => '10°C - 16°C']];
        $gallery = ['1486299267070-83823f5448dd', '1533929736458-ca588d08c8be', '1505761671935-60b3a7427bad', '1513635269975-59663e0ac1ad', '1530789253388-582c481c54b0', '1488646953014-85cb44e25828'];

        $destData = [
            ['United Kingdom', 'Europe', '1513635269975-59663e0ac1ad', 'London', ['English', 'Pound sterling (GBP)', '242,495 km²', '67M', 'UTC+0', 'May, June, July, August']],
            ['Turkey', 'Europe', '1524231757912-21f4fe3a7200', 'Istanbul', ['Turkish, Kurdish, Arabic, Zaza', 'Turkish Lira', '783,562 km²', '85M', 'UTC+3', 'April, May, September, October']],
            ['Switzerland', 'Europe', '1530122037265-a5f1f91d3b99', 'Zermatt', ['German, French, Italian', 'Swiss Franc (CHF)', '41,285 km²', '8.8M', 'UTC+1', 'June, July, August, December']],
            ['France', 'Europe', '1502602898657-3e91760cbb34', 'Paris', ['French', 'Euro (EUR)', '551,695 km²', '68M', 'UTC+1', 'April, May, June, September']],
            ['Thailand', 'Asia', '1552465011-b4e21bf6e79a', 'Krabi', ['Thai', 'Thai Baht (THB)', '513,120 km²', '70M', 'UTC+7', 'November, December, January, February']],
            ['Australia', 'Oceania', '1506973035872-a4ec16b8e8d9', 'Sydney', ['English', 'Australian Dollar (AUD)', '7.69M km²', '26M', 'UTC+10', 'September, October, November, March']],
            ['United Arab Emirates', 'Middle East', '1512453979798-5ea266f8880c', 'Dubai', ['Arabic, English', 'UAE Dirham (AED)', '83,600 km²', '9.4M', 'UTC+4', 'November, December, January, February']],
            ['Italy', 'Europe', '1552832230-c0197dd311b5', 'Rome', ['Italian', 'Euro (EUR)', '301,340 km²', '59M', 'UTC+1', 'April, May, September, October']],
            ['Japan', 'Asia', '1493976040374-85c8e12f0c0e', 'Kyoto', ['Japanese', 'Japanese Yen (JPY)', '377,975 km²', '125M', 'UTC+9', 'March, April, October, November']],
            ['Egypt', 'Africa', '1539650116574-8efeb43e2750', 'Giza', ['Arabic', 'Egyptian Pound (EGP)', '1.01M km²', '105M', 'UTC+2', 'October, November, February, March']],
            ['India', 'Asia', '1564507592333-c60657eea523', 'Agra', ['Hindi, English', 'Indian Rupee (INR)', '3.29M km²', '1.4B', 'UTC+5:30', 'October, November, February, March']],
            ['China', 'Asia', '1508804185872-d7badad00f7d', 'Beijing', ['Mandarin', 'Renminbi (CNY)', '9.6M km²', '1.4B', 'UTC+8', 'April, May, September, October']],
            ['Greece', 'Europe', '1570077188670-e3a8d69ac5ff', 'Santorini', ['Greek', 'Euro (EUR)', '131,957 km²', '10.4M', 'UTC+2', 'May, June, September, October']],
            ['Morocco', 'Africa', '1489749798305-4fea3ae63d43', 'Marrakesh', ['Arabic, Berber, French', 'Moroccan Dirham (MAD)', '446,550 km²', '37M', 'UTC+1', 'March, April, May, October']],
            ['Indonesia', 'Asia', '1537996194471-e657df975ab4', 'Bali', ['Indonesian', 'Indonesian Rupiah (IDR)', '1.9M km²', '277M', 'UTC+8', 'April, May, June, September']],
            ['Brazil', 'Americas', '1483729558449-99ef09a8c325', 'Rio de Janeiro', ['Portuguese', 'Brazilian Real (BRL)', '8.5M km²', '216M', 'UTC-3', 'December, January, February, March']],
        ];
        $dest = [];
        foreach ($destData as $i => [$name, $continent, $img, $city, $info]) {
            $dest[$name] = Destination::create([
                'name' => $name, 'slug' => Str::slug($name), 'continent' => $continent,
                'travelers_count' => 174688 - $i * 3517,
                'image' => $this->img($img, 900), 'banner_image' => $this->img($img, 1800),
                'gallery' => array_map(fn ($g) => $this->img($g, 900), array_merge([$img], array_slice($gallery, 0, 5 + ($i % 2) * 8))),
                'about' => "<p>{$city}, the vibrant and historic heart of {$name}, offers an enchanting blend of cultures, sights, and experiences that captivate every traveler's heart. As a cultural and economic hub, it seamlessly fuses rich heritage with modernity, creating an unforgettable journey for visitors.</p><p>The region is home to some of the world's most iconic landmarks. Wandering through the bustling streets, you'll find an array of delightful markets where you can haggle for unique souvenirs, immerse yourself in the aromatic spices, and savor traditional local delights. As the sun sets, head to the waterfront for a magical view of the skyline. Prepare your taste buds for an unforgettable gastronomic adventure, where a delightful fusion of flavors awaits you at every turn.</p>",
                'basic_info' => array_map(fn ($l, $v) => ['label' => $l, 'value' => $v], ['Country', 'Language', 'Currency', 'Area', 'Population', 'Time Zone', 'Time to Travel'], array_merge([$name], $info)),
                'weather' => $weather,
                'map_query' => "$city, $name",
                'is_featured' => $i < 8,
                'sort_order' => $i,
            ]);
        }

        /* ---------- Tours & activities ---------- */
        $itinerary = [
            ['title' => 'Welcome & Arrival', 'description' => "Arrive at the airport where our guide will meet you and transfer you to the hotel. Evening welcome dinner with the group.\n• Free drinks\n• Awesome breakfast\n• 5 star accommodation"],
            ['title' => 'City Highlights', 'description' => 'A full day exploring the most iconic landmarks with a licensed local guide, including skip-the-line entry.'],
            ['title' => 'Countryside Escape', 'description' => 'Drive out to the countryside for scenic viewpoints, a traditional lunch and time to relax.'],
            ['title' => 'Hidden Gems', 'description' => 'Discover off-the-beaten-path neighbourhoods, local artisans and markets.'],
            ['title' => 'Farewell', 'description' => 'Free morning for last-minute shopping before your airport transfer.'],
        ];
        $overview = '<p>Experience the very best of the region on this carefully crafted journey. From iconic landmarks to hidden local favourites, every day blends guided discovery with time to explore on your own.</p><p>Our small groups and expert local guides make sure you see more, learn more and enjoy every moment — with comfortable accommodation, handpicked restaurants and seamless transfers taken care of for you.</p>';

        $tourData = [
            // title, destination, location, image, price, duration, categories, kind
            ['Wonders of the West Coast & Kimberley', 'Australia', 'Budapest, Hungary', '1516483638261-f4dbaf036963', 520, '7 days', ['Adventure', 'Beaches'], 'tour'],
            ['Windsor Castle, and Bath from London', 'United Kingdom', 'Greater London, UK', '1505761671935-60b3a7427bad', 350, '7 days', ['City Tours', 'Museum Tours'], 'tour'],
            ['Enchanting Great Barrier Reef, Aquatic Wonderland', 'Australia', 'Australia', '1514565131-fce0801e5785', 450, '7 days', ['Boat Tours', 'Beaches'], 'tour'],
            ['Ancient Heritage and Desert Adventures', 'Morocco', 'Oman', '1533105079780-92b9be482077', 599, '7 days', ['Adventure', 'Hiking'], 'tour'],
            ['Captivating Tokyo, Serenity and Tradition', 'Japan', 'Japan', '1540959733332-eab4deabeeaf', 520, '7 days', ['City Tours', 'Food'], 'tour'],
            ['Southern Capitals City Meets Bush', 'China', 'Beijing, China', '1508804185872-d7badad00f7d', 360, '7 days', ['City Tours', 'Adventure'], 'tour'],
            ['Romantic Venice, The City of Canals and Love', 'Italy', 'Italy', '1523906834658-6e24ef2386f9', 400, '5 days', ['Honeymoon', 'Boat Tours'], 'tour'],
            ['Lush Amazon Rainforest Waiting to Be Explored', 'Brazil', 'Brazil', '1483729558449-99ef09a8c325', 520, '9 days', ['Adventure', 'Wildlife'], 'tour'],
            ['Unraveling Ancient Wonders, Exploring Egypt', 'Egypt', 'Egypt', '1539650116574-8efeb43e2750', 200, '6 days', ['Museum Tours', 'Adventure'], 'tour'],
            ['Westminster Walking Tour & Abbey Entry', 'United Kingdom', 'London', '1486299267070-83823f5448dd', 120, '1 day', ['City Tours', 'Museum Tours'], 'tour'],
            ['Swiss Alps Grand Rail Journey', 'Switzerland', 'Zermatt, Switzerland', '1530122037265-a5f1f91d3b99', 980, '8 days', ['Adventure', 'Hiking'], 'tour'],
            ['Island Hopping in the Andaman Sea', 'Thailand', 'Krabi, Thailand', '1552465011-b4e21bf6e79a', 430, '6 days', ['Beaches', 'Boat Tours'], 'tour'],
            ['Dubai Desert Safari & Skyline', 'United Arab Emirates', 'Dubai, UAE', '1512453979798-5ea266f8880c', 299, '4 days', ['Adventure', 'City Tours'], 'tour'],
            ['Golden Triangle & Taj Mahal Sunrise', 'India', 'Agra, India', '1564507592333-c60657eea523', 380, '6 days', ['City Tours', 'Museum Tours'], 'tour'],
            ['Santorini Sunsets Honeymoon Escape', 'Greece', 'Santorini, Greece', '1570077188670-e3a8d69ac5ff', 890, '5 days', ['Honeymoon', 'Beaches'], 'tour'],
            ['Paris Art, Wine & Eiffel Evenings', 'France', 'Paris, France', '1502602898657-3e91760cbb34', 640, '5 days', ['City Tours', 'Food'], 'tour'],
            ['Bali Temples & Rice Terraces', 'Indonesia', 'Bali, Indonesia', '1537996194471-e657df975ab4', 340, '6 days', ['Adventure', 'Food'], 'tour'],
            ['Bosphorus Cruise & Grand Bazaar', 'Turkey', 'Istanbul, Turkey', '1524231757912-21f4fe3a7200', 260, '4 days', ['City Tours', 'Boat Tours'], 'tour'],
            // activities
            ['High Speed Thames River RIB Cruise in London', 'United Kingdom', 'London, UK', '1533929736458-ca588d08c8be', 75, '2 hours', ['Boat Tours'], 'activity'],
            ['Stonehenge, Windsor Castle and Bath with Pub Lunch', 'United Kingdom', 'London, UK', '1500530855697-b586d89ba3ee', 140, 'Full Day', ['Museum Tours'], 'activity'],
            ['Edinburgh Darkside Walking Tour', 'United Kingdom', 'Edinburgh, UK', '1448375240586-882707db888b', 45, '3 hours', ['City Tours'], 'activity'],
            ['Lake District Sunrise Hike', 'United Kingdom', 'Cumbria, UK', '1506905925346-21bda4d32df4', 60, '5 hours', ['Hiking'], 'activity'],
            ['Interlaken Paragliding Flight', 'Switzerland', 'Interlaken, Switzerland', '1504150558240-0b4fd8946624', 180, '2 hours', ['Paragliding', 'Adventure'], 'activity'],
            ['Phi Phi Islands Snorkel Day Trip', 'Thailand', 'Phuket, Thailand', '1514282401047-d79a71a590e8', 95, 'Full Day', ['Beaches', 'Boat Tours'], 'activity'],
            ['Tokyo Street Food Night Walk', 'Japan', 'Tokyo, Japan', '1493976040374-85c8e12f0c0e', 85, '4 hours', ['Food', 'City Tours'], 'activity'],
        ];
        $galleryPool = ['1469474968028-56623f02e42e', '1476514525535-07fb3b4ae5f1', '1501785888041-af3ef285b470', '1494500764479-0c8f2919a3d8', '1452421822248-d4c2b47f0c81', '1520250497591-112f2f40a3f4'];

        $tours = collect();
        foreach ($tourData as $i => [$title, $d, $loc, $img, $price, $dur, $tcats, $kind]) {
            $tour = Tour::create([
                'destination_id' => $dest[$d]->id, 'title' => $title, 'slug' => Str::slug($title), 'kind' => $kind, 'location' => $loc,
                'image' => $this->img($img, 900),
                'gallery' => array_map(fn ($g) => $this->img($g, 1200), array_merge([$img], $galleryPool)),
                'video_url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                'price' => $price, 'kid_price' => round($price * .75), 'child_price' => round($price * .5),
                'duration' => $dur, 'max_people' => $kind === 'tour' ? 25 : 12, 'min_age' => $kind === 'tour' ? '12+' : '8+',
                'overview' => $overview,
                'included' => ['Pick and Drop Services', '1 Meal Per Day', 'Cruise Dinner & Music Event', 'Visit 7 Best Places in the City With Group'],
                'excluded' => ['Additional Services', 'Insurance', 'Food & Drinks', 'Tickets'],
                'itinerary' => $kind === 'tour' ? $itinerary : [],
                'available_times' => ['09:00 AM', '12:00 PM', '03:00 PM'],
                'map_query' => $loc,
                'is_featured' => $i < 8,
                'sort_order' => $i,
            ]);
            $tour->categories()->sync(collect($tcats)->map(fn ($c) => $cats[$c]->id));
            $tours->push($tour);
        }

        /* ---------- Reviews ---------- */
        $names = ['Sindy Simmons', 'Marcus Lee', 'Priya Sharma', 'Tom Becker', 'Aisha Khan', 'Lucas Martin', 'Emma Wilson', 'Kenji Sato'];
        $comments = [
            'Objectively productivate just in time information with dynamic channels. Energistically exploit seamless growth strategies after 24/7 experiences.',
            'Fantastic trip from start to finish. Our guide was knowledgeable and the itinerary was perfectly paced.',
            'Great value for money — hotels were comfortable and the group was small, which made it feel personal.',
            'Absolutely breathtaking views. Would book again with this company without hesitation!',
        ];
        foreach ($tours as $tour) {
            foreach (range(1, mt_rand(2, 6)) as $n) {
                $r = new Review([
                    'name' => $names[array_rand($names)], 'email' => 'guest'.mt_rand(1, 999).'@example.com',
                    'services' => mt_rand(4, 5), 'locations' => mt_rand(3, 5), 'amenities' => mt_rand(3, 5), 'prices' => mt_rand(4, 5), 'comfort' => mt_rand(4, 5),
                    'comment' => $comments[array_rand($comments)], 'is_approved' => true,
                ]);
                $r->tour_id = $tour->id;
                $r->rating = Review::averageOf($r);
                $r->created_at = now()->subDays(mt_rand(3, 200));
                $r->save();
            }
        }
        $pending = new Review(['name' => 'New Visitor', 'email' => 'visitor@example.com', 'services' => 5, 'locations' => 4, 'amenities' => 4, 'prices' => 5, 'comfort' => 4, 'comment' => 'Just got back — loved it! (awaiting moderation)']);
        $pending->tour_id = $tours->first()->id;
        $pending->rating = Review::averageOf($pending);
        $pending->save();

        /* ---------- Bookings ---------- */
        $statuses = ['pending', 'confirmed', 'confirmed', 'completed', 'cancelled'];
        foreach (range(1, 18) as $n) {
            $tour = $tours->random();
            $adults = mt_rand(1, 4);
            $kids = mt_rand(0, 2);
            $b = Booking::create([
                'tour_id' => $tour->id, 'user_id' => $n % 4 === 0 ? $customer->id : null,
                'name' => $n % 4 === 0 ? $customer->name : $names[array_rand($names)], 'email' => $n % 4 === 0 ? $customer->email : 'guest'.$n.'@example.com',
                'phone' => '+1 555 01'.str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                'travel_date' => now()->addDays(mt_rand(5, 120)), 'travel_time' => '09:00 AM',
                'adults' => $adults, 'kids' => $kids, 'children' => 0,
                'total' => $adults * $tour->price + $kids * $tour->kidPrice(),
                'status' => $statuses[array_rand($statuses)],
            ]);
            $b->created_at = now()->subDays(mt_rand(0, 13))->subHours(mt_rand(0, 20));
            $b->save();
        }

        /* ---------- Blog ---------- */
        $bc = [];
        foreach (['Company News', 'Lifestyle', 'Social Media', 'Travel Guide', 'Tips & Tricks'] as $name) {
            $bc[] = BlogCategory::create(['name' => $name, 'slug' => Str::slug($name)]);
        }
        $postData = [
            ['The Impact of Covid-19 on travel & tourism industry', '1503220317375-aaad61436b1b'],
            ['10 Hidden Beaches You Need to Visit This Summer', '1514282401047-d79a71a590e8'],
            ['A First-Timer\'s Guide to Exploring London', '1513635269975-59663e0ac1ad'],
            ['Hiking the Great Wall: What Nobody Tells You', '1508804185872-d7badad00f7d'],
            ['How to Pack Light for a Two-Week Adventure', '1469854523086-cc02fe5d8800'],
            ['Hot Air Balloon Rides: Bucket List Destinations', '1507608616759-54f48f0af0ee'],
            ['Street Food Capitals of Asia, Ranked', '1528127269322-539801943592'],
        ];
        $body = '<p>Laboratories used for scientific research take many forms because of the differing requirements of specialists in the various fields of science and engineering. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, aperiam ipsquae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p><p>Nemo enim voluptatem voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit.</p><h3>Planning your trip</h3><p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, aperiam ipsquae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>';
        $tagsPool = ['Activity', 'City', 'Tour', 'Destination', 'Museums', 'Sports', 'Fishing', 'Cooking', 'Yacht', 'Luxury', 'Mountain'];
        foreach ($postData as $i => [$title, $img]) {
            $post = Post::create([
                'blog_category_id' => $bc[$i % count($bc)]->id, 'user_id' => $admin->id,
                'title' => $title, 'slug' => Str::slug($title), 'image' => $this->img($img, 1400),
                'excerpt' => 'Istanbul, the vibrant and historic city straddling the continents of Europe and Asia, offers an enchanting blend of cultures, sights, and experiences that captivate...',
                'body' => $body, 'tags' => array_values(array_intersect_key($tagsPool, array_flip(array_rand($tagsPool, 3)))),
                'published_at' => now()->subDays(($i + 1) * 9),
            ]);
            $post->comments()->create(['name' => 'Jonathan Doe', 'email' => 'jon@example.com', 'body' => 'Objectively productivate just in time information with dynamic channels. Energistically exploit seamless growth strategies after 24/7 experiences.', 'is_approved' => true]);
        }

        /* ---------- About page content ---------- */
        $features = [
            ['Cheap Rates', 'cheap-rates'], ['Best Travel Plan', 'travel-plan'], ['Easy & Quick Booking', 'booking'],
            ['Hand-picked Tour', 'hand-picked'], ['Private Guide', 'private-guide'], ['Customer Care 24/7', 'support'],
        ];
        foreach ($features as $i => [$title, $icon]) {
            Feature::create(['title' => $title, 'icon' => "/images/icons/$icon.svg", 'description' => 'Credibly target visionary portals rather than prospective human capital.', 'sort_order' => $i]);
        }
        $team = [
            ['Antoni Shkraba', 'Founder & Director', '1494790108377-be9c29b29330'],
            ['Andrew Davie', 'Chief Operating Officer', '1507003211169-0a1dd7228f2d'],
            ['Orlando Diggs', 'Director - Hotels', '1544005313-94ddf0286df2'],
            ['Philip Martin', 'Chief Executive', '1500648767791-00dcc994a43e'],
            ['Tamara Bellis', 'Customer Support', '1438761681033-6461ffad8d80'],
            ['Kevin Brooks', 'Head of Tours', '1472099645785-5658abf4ff4e'],
        ];
        foreach ($team as $i => [$name, $pos, $img]) {
            TeamMember::create(['name' => $name, 'position' => $pos, 'photo' => $this->img($img, 500), 'facebook' => '#', 'twitter' => '#', 'linkedin' => '#', 'sort_order' => $i]);
        }
        foreach ([['Molie Rosa', 'Photographer'], ['David Chen', 'Travel Blogger'], ['Amara Okafor', 'Family Traveler']] as $i => [$name, $role]) {
            Testimonial::create(['name' => $name, 'designation' => $role, 'content' => 'The UI designs he crafted are top-notch, and the design system he integrated allows for straight forward fixes and bulk updates throughout almost every area of the app.', 'sort_order' => $i]);
        }
        foreach (['Summer', 'Start Travel', 'Mountains', 'Say Yes', "Let's Go"] as $i => $name) {
            Partner::create(['name' => $name, 'sort_order' => $i]);
        }

        /* ---------- CMS pages ---------- */
        $pages = [
            ['Data Policy', '<h2>How we use your data</h2><p>We only collect the information needed to process your bookings and respond to your enquiries. We never sell your personal data.</p><h3>What we collect</h3><p>Your name, email address, phone number and booking details.</p><h3>Your rights</h3><p>You may request a copy or deletion of your data at any time by contacting us.</p>'],
            ['Terms & Conditions', '<h2>Booking terms</h2><p>All bookings are subject to availability and are confirmed once our team reviews them. Cancellations made more than 14 days before departure are fully refundable.</p>'],
            ['FAQ', '<h3>How do I book a tour?</h3><p>Choose a tour, pick a date and the number of travellers, then confirm your details. Our team will contact you to finalise payment.</p><h3>Can I change my booking?</h3><p>Yes — contact us with your booking reference and we will help.</p>'],
        ];
        foreach ($pages as $i => [$title, $body]) {
            Page::create(['title' => $title, 'slug' => Str::slug($title), 'body' => $body, 'sort_order' => $i]);
        }
    }
}
