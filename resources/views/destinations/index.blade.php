@extends('layouts.app')
@section('title', 'Destinations')

@section('content')
@include('partials.banner', ['title' => 'Destination', 'image' => setting('banner_destinations'), 'crumbs' => ['Destination' => null]])
<div class="container search-wrap-banner">@include('partials.search-box')</div>

<section class="section-sm" style="padding-bottom:100px">
    <div class="container">
        @if ($destinations->isEmpty())
            <div class="empty">No destinations yet.</div>
        @else
            @include('partials.mosaic')
        @endif
    </div>
</section>
@endsection
