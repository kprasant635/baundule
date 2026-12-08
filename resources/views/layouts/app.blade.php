<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif{{ setting('site_name') }}</title>
    <meta name="description" content="@yield('description', setting('meta_description'))">
    @if (setting('favicon'))<link rel="icon" href="{{ media(setting('favicon')) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Satisfy&family=Work+Sans:ital,wght@0,600;0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <style>:root{--primary:{{ setting('primary_color') }};--heading:{{ setting('heading_color') }}}</style>
    @stack('head')
</head>
<body class="@yield('body_class')">
@php
    $socials = collect(['twitter', 'linkedin', 'google', 'pinterest', 'facebook', 'instagram'])->filter(fn ($s) => setting($s));
    $navActive = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
@endphp

<div class="topbar">
    <div class="container">
        <div>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('top_phone')) }}">{{ setting('top_phone') }}</a>
            <span class="sep hide-sm">|</span>
            <a class="hide-sm" href="mailto:{{ setting('top_email') }}">{{ setting('top_email') }}</a>
        </div>
        <div class="socials">
            @foreach ($socials->take(4) as $s)
                <a href="{{ setting($s) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($s) }}"><x-icon :name="$s" size="12" /></a>
            @endforeach
            <span class="sep">|</span>
            <span>{{ setting('currency_code') }}</span>
        </div>
    </div>
</div>

<header class="header" id="header">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">
            @if (setting('logo'))
                <img src="{{ media(setting('logo')) }}" alt="{{ setting('site_name') }}">
            @else
                <x-icon name="plane" size="26" class="mark" /> {{ setting('site_name') }}
            @endif
        </a>

        <nav class="nav" id="nav">
            <a href="{{ route('home') }}" class="{{ $navActive('home') }}">Home</a>
            <a href="{{ route('about') }}" class="{{ $navActive('about') }}">About</a>
            <a href="{{ route('tours.index') }}" class="{{ $navActive('tours.*') }}">Tours</a>
            <a href="{{ route('destinations.index') }}" class="{{ $navActive('destinations.*') }}">Destination</a>
            <a href="{{ route('blog.index') }}" class="{{ $navActive('blog.*') }}">Blog</a>
            @if ($menuPages->isNotEmpty())
                <div class="dropdown {{ $navActive('pages.*') }}">
                    <button type="button">Pages <x-icon name="chevron-down" size="14" /></button>
                    <div class="dropdown-menu">
                        @foreach ($menuPages as $p)
                            <a href="{{ route('pages.show', $p->slug) }}">{{ $p->title }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
            <a href="{{ route('contact') }}" class="{{ $navActive('contact') }}">Contact</a>
        </nav>

        <div class="header-actions">
            <button type="button" id="searchToggle" aria-label="Search"><x-icon name="search" size="20" /></button>
            @auth
                <div class="dropdown">
                    <button type="button"><x-icon name="user" size="18" /> <span class="label">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span></button>
                    <div class="dropdown-menu" style="left:auto;right:0">
                        @if (auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Admin panel</a>@endif
                        <a href="{{ route('account') }}">My account</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<a href="#" onclick="this.closest('form').submit();return false;">Log out</a></form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"><x-icon name="user" size="18" /> <span class="label">Login / Signup</span></a>
            @endauth
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Menu"><x-icon name="menu" size="22" /></button>
        </div>
    </div>
    <form class="search-pop" id="searchPop" action="{{ route('tours.index') }}">
        <div class="input-icon"><x-icon name="search" size="16" /><input class="input" name="q" placeholder="Search tours, places…" autocomplete="off"></div>
    </form>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="logo">
                    @if (setting('logo_light'))
                        <img src="{{ media(setting('logo_light')) }}" alt="{{ setting('site_name') }}">
                    @else
                        <x-icon name="plane" size="26" class="mark" /> {{ setting('site_name') }}
                    @endif
                </a>
                <div class="help">Need any help?</div>
                <div class="call">Call Us: <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></div>
                <div>{{ setting('address') }}</div>
                <div><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></div>
                <div class="social">
                    @foreach ($socials->only([4, 0, 1, 5]) as $s)
                        <a href="{{ setting($s) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($s) }}"><x-icon :name="$s" size="16" /></a>
                    @endforeach
                </div>
            </div>
            <div class="links">
                <div>
                    <h5>Company</h5>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('blog.index') }}">Travel Guides</a></li>
                        @foreach ($menuPages->take(3) as $p)
                            <li><a href="{{ route('pages.show', $p->slug) }}">{{ $p->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h5>Top Destination</h5>
                    <ul class="two">
                        @foreach ($footerDestinations as $d)
                            <li><a href="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="newsletter">
                <h5>Sign up Newsletter</h5>
                <form method="POST" action="{{ route('newsletter') }}">
                    @csrf
                    <div class="input-icon"><x-icon name="send" size="15" /><input class="input" type="email" name="newsletter_email" placeholder="Enter email..." required></div>
                    @error('newsletter_email', 'newsletter')<div class="error">{{ $message }}</div>@enderror
                    <button class="btn">Submit</button>
                </form>
                <div class="copy">{{ str_replace('{year}', date('Y'), setting('footer_copyright')) }}</div>
            </div>
        </div>
    </div>
</footer>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lb-close" type="button" aria-label="Close"><x-icon name="x" size="22" /></button>
    <button class="lb-prev" type="button" aria-label="Previous"><x-icon name="chevron-left" size="22" /></button>
    <div class="lb-stage"></div>
    <button class="lb-next" type="button" aria-label="Next"><x-icon name="chevron-right" size="22" /></button>
</div>

@if (session('success'))<div class="flash" role="status">{{ session('success') }}</div>@endif
@if (session('error'))<div class="flash error" role="alert">{{ session('error') }}</div>@endif

<script>window.APP = { loginUrl: @json(route('login')), authed: @json(auth()->check()), currency: @json(setting('currency_symbol')) };</script>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@stack('scripts')
</body>
</html>
