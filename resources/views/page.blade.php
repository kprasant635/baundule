@extends('layouts.app')
@section('title', $page->title)

@section('content')
@include('partials.banner', ['title' => $page->title, 'image' => $page->banner_image ?: setting('banner_about'), 'crumbs' => [$page->title => null]])
<section class="section">
    <div class="container article prose">{!! $page->body !!}</div>
</section>
@endsection
