@extends('layouts.app')
@section('title', 'Sign up')

@section('content')
@include('partials.banner', ['title' => 'Sign up', 'image' => setting('banner_account'), 'crumbs' => ['Sign up' => null]])
<section class="section">
    <div class="auth-card">
        <h2>Create your account</h2>
        <p>Save tours to your wishlist and track your bookings.</p>
        @include('partials.errors')
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" value="{{ old('name') }}" required autofocus></div>
            <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label for="password">Password</label><input class="input" type="password" id="password" name="password" required minlength="8"></div>
            <div class="field"><label for="password_confirmation">Confirm password</label><input class="input" type="password" id="password_confirmation" name="password_confirmation" required></div>
            <button class="btn btn-block">Sign up</button>
        </form>
        <p style="margin-top:20px;font-size:14px;text-align:center">Already have an account? <a href="{{ route('login') }}" style="color:var(--primary)">Log in</a></p>
    </div>
</section>
@endsection
