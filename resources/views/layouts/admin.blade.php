@php
    use App\Admin\ResourceRegistry;
    $registry = ResourceRegistry::all();
    $badges = [
        'bookings' => \App\Models\Booking::where('status', 'pending')->count(),
        'reviews' => \App\Models\Review::where('is_approved', false)->count(),
        'comments' => \App\Models\Comment::where('is_approved', false)->count(),
        'messages' => \App\Models\ContactMessage::where('is_read', false)->count(),
    ];
    $current = request()->route('slug');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · {{ setting('site_name') }} Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <style>:root{--p:{{ setting('primary_color') }}}</style>
    @stack('head')
</head>
<body>
<div class="app">
    <aside class="side" id="side">
        <a href="{{ route('admin.dashboard') }}" class="brand"><x-icon name="plane" size="22" /> {{ setting('site_name') }}</a>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}"><x-icon name="home" size="17" /> Dashboard</a>
        @foreach (ResourceRegistry::menu() as $group => $slugs)
            <h6>{{ $group }}</h6>
            @foreach ($slugs as $slug)
                @php $res = $registry[$slug]; @endphp
                <a href="{{ route('admin.resource.index', $slug) }}" class="{{ $current === $slug ? 'on' : '' }}">
                    <x-icon :name="$res::$icon" size="17" /> {{ $res::$label }}
                    @if (! empty($badges[$slug]))<span class="count">{{ $badges[$slug] }}</span>@endif
                </a>
            @endforeach
        @endforeach
        <h6>System</h6>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'on' : '' }}"><x-icon name="settings" size="17" /> Site settings</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="menu-btn" type="button" onclick="document.getElementById('side').classList.toggle('open')" aria-label="Menu"><x-icon name="menu" size="22" /></button>
            <div class="hide-sm" style="color:var(--muted)">@yield('title', 'Dashboard')</div>
            <div class="right">
                <a href="{{ route('home') }}" target="_blank"><x-icon name="external" size="16" /> <span class="hide-sm">View site</span></a>
                <a href="{{ route('admin.resource.edit', ['users', auth()->id()]) }}"><x-icon name="user" size="16" /> <span class="hide-sm">{{ auth()->user()->name }}</span></a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button><x-icon name="logout" size="16" /> <span class="hide-sm">Log out</span></button></form>
            </div>
        </header>
        <div class="content">
            @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="flash error">{{ session('error') }}</div>@endif
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
@stack('scripts')
</body>
</html>
