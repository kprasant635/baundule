@extends('layouts.admin')
@php $editing = $model->exists; @endphp
@section('title', ($editing ? 'Edit ' : 'New ').strtolower($res::$singular))

@section('content')
<div class="page-head">
    <div>
        <div class="sub"><a href="{{ route('admin.resource.index', $slug) }}">{{ $res::$label }}</a> /</div>
        <h1>{{ $editing ? $res::title($model) : 'New '.strtolower($res::$singular) }}</h1>
    </div>
    <div class="actions">
        @if ($editing && ($url = $res::viewUrl($model)))<a href="{{ $url }}" target="_blank" class="btn btn-light"><x-icon name="external" size="15" /> View on site</a>@endif
        @if ($editing && $res::$canCreate)<a href="{{ route('admin.resource.create', $slug) }}" class="btn btn-light"><x-icon name="plus" size="15" /> New</a>@endif
    </div>
</div>

@if ($errors->any())<div class="flash error">Please fix the highlighted fields.</div>@endif

<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.resource.update', [$slug, $model->getKey()]) : route('admin.resource.store', $slug) }}">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card">
        <div class="fields">
            @foreach ($fields as $f)
                @php
                    $n = $f['name'];
                    $value = ($f['type'] ?? '') === 'belongsToMany'
                        ? ($editing ? $model->$n : collect())
                        : ($editing ? $model->$n : ($f['default'] ?? null));
                    if (($f['type'] ?? '') === 'password') { $value = null; }
                @endphp
                @include('admin.partials.field', ['f' => $f, 'value' => $value])
            @endforeach
        </div>
    </div>
    <div class="form-foot">
        <a href="{{ route('admin.resource.index', $slug) }}" class="btn btn-light">Back to list</a>
        <button class="btn"><x-icon name="check" size="15" /> {{ $editing ? 'Save changes' : 'Create '.strtolower($res::$singular) }}</button>
    </div>
</form>

@if ($editing && $res::$canDelete)
    <form method="POST" action="{{ route('admin.resource.destroy', [$slug, $model->getKey()]) }}" onsubmit="return confirm('Delete this {{ strtolower($res::$singular) }}? This cannot be undone.')" style="margin-top:40px">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm"><x-icon name="trash" size="14" /> Delete {{ strtolower($res::$singular) }}</button>
    </form>
@endif
@endsection
