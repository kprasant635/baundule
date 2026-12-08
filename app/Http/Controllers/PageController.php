<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Feature;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('about', [
            'features' => Feature::active()->get(),
            'team' => TeamMember::active()->get(),
            'testimonials' => Testimonial::active()->get(),
            'partners' => Partner::active()->get(),
        ]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:120',
            'email' => 'required|email|max:190',
            'message' => 'required|max:5000',
        ]);
        ContactMessage::create($data);

        return back()->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validateWithBag('newsletter', ['newsletter_email' => 'required|email|max:190']);
        Subscriber::firstOrCreate(['email' => strtolower($data['newsletter_email'])]);

        return back()->with('success', 'Thanks for subscribing to our newsletter!');
    }

    public function show(Page $page)
    {
        abort_unless($page->is_active, 404);

        return view('page', compact('page'));
    }
}
