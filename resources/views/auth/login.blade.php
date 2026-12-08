@extends('layouts.app')
@section('title', 'Login')

@section('content')
@include('partials.banner', ['title' => 'Login', 'image' => setting('banner_account'), 'crumbs' => ['Login' => null]])
<section class="section">
    <div class="auth-card">
        <h2>Welcome back</h2>
        <p>Log in to manage your bookings and wishlist.</p>
        @include('partials.errors')
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus></div>
            <div class="field"><label for="password">Password</label><input class="input" type="password" id="password" name="password" required></div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
            <button class="btn btn-block" style="margin-top:10px">Log in</button>
        </form>
        <p style="margin-top:20px;font-size:14px;text-align:center">New here? <a href="{{ route('register') }}" style="color:var(--primary)">Create an account</a></p>
    </div>
</section>
@endsection
