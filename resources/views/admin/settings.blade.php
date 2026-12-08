@extends('layouts.admin')
@section('title', 'Site settings')

@section('content')
<div class="page-head"><div><h1>Site settings</h1><div class="sub">Text, images, colours and contact details used across the website.</div></div></div>

<div class="tabs">
    @foreach ($groups as $name => $fields)
        <a href="{{ route('admin.settings', ['tab' => $name]) }}" class="{{ $tab === $name ? 'on' : '' }}">{{ $name }}</a>
    @endforeach
</div>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="card">
        <div class="fields">
            @foreach ($groups[$tab] as $f)
                @include('admin.partials.field', ['f' => $f, 'value' => $values[$f['name']] ?? null])
            @endforeach
        </div>
    </div>
    <div class="form-foot">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-light"><x-icon name="external" size="15" /> Preview site</a>
        <button class="btn"><x-icon name="check" size="15" /> Save {{ strtolower($tab) }}</button>
    </div>
</form>
@endsection
