@extends('layouts.admin')
@section('title', $res::$label)

@php $bools = collect($res::columns())->where('type', 'bool'); @endphp

@section('content')
<div class="page-head">
    <div><h1>{{ $res::$label }}</h1><div class="sub">{{ $items->total() }} {{ \Illuminate\Support\Str::plural('record', $items->total()) }}</div></div>
    <div class="actions">
        <a href="{{ route('admin.resource.export', $slug) }}" class="btn btn-light"><x-icon name="download" size="15" /> Export CSV</a>
        @if ($res::$canCreate)<a href="{{ route('admin.resource.create', $slug) }}" class="btn"><x-icon name="plus" size="15" /> New {{ strtolower($res::$singular) }}</a>@endif
    </div>
</div>

<div class="toolbar">
    <form class="search" method="GET">
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($res::$label) }}…">
        @if ($filter)
            <select class="input" name="filter" style="max-width:180px" onchange="this.form.submit()">
                <option value="">All {{ strtolower($filter['label']) }}</option>
                @foreach ($filter['options'] as $k => $v)<option value="{{ $k }}" @selected(request('filter') === (string) $k)>{{ $v }}</option>@endforeach
            </select>
        @endif
        <button class="btn btn-light"><x-icon name="search" size="15" /></button>
        @if (request()->hasAny(['q', 'filter']))<a href="{{ route('admin.resource.index', $slug) }}" class="btn btn-light">Clear</a>@endif
    </form>
    <form class="bulk" id="bulk" method="POST" action="{{ route('admin.resource.bulk', $slug) }}" onsubmit="return this.action.value !== 'delete' || confirm('Delete the selected items? This cannot be undone.')">
        @csrf
        <span data-bulk-count style="color:var(--muted)"></span>
        <select class="input" name="action" style="width:auto">
            @foreach ($bools as $b)
                <option value="set:{{ $b['name'] }}">Mark: {{ $b['label'] }}</option>
                <option value="unset:{{ $b['name'] }}">Unmark: {{ $b['label'] }}</option>
            @endforeach
            @if ($res::$canDelete)<option value="delete">Delete</option>@endif
        </select>
        <button class="btn btn-light">Apply</button>
    </form>
</div>

<div class="table-wrap">
    @if ($items->isEmpty())
        <div class="empty">Nothing here yet.@if ($res::$canCreate) <a href="{{ route('admin.resource.create', $slug) }}" style="color:var(--p)">Create the first one</a>.@endif</div>
    @else
    <table>
        <thead>
            <tr>
                <th style="width:36px"><input type="checkbox" data-check-all></th>
                @foreach ($res::columns() as $c)<th>{{ $c['label'] }}</th>@endforeach
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach ($items as $item)
            @php $editUrl = $res::$canEdit ? route('admin.resource.edit', [$slug, $item->getKey()]) : null; @endphp
            <tr>
                <td><input type="checkbox" name="ids[]" value="{{ $item->getKey() }}" form="bulk" data-check></td>
                @foreach ($res::columns() as $i => $c)
                    @php $v = data_get($item, $c['name']); $t = $c['type'] ?? 'text'; @endphp
                    @if ($t === 'image')
                        <td class="thumb">@if ($v)<img src="{{ media($v) }}" alt="">@endif</td>
                    @elseif ($t === 'bool')
                        <td>@if ($v)<x-icon name="check" size="18" class="yes" />@else<x-icon name="x" size="16" class="no" />@endif</td>
                    @elseif ($t === 'money')
                        <td>{{ money($v, 2) }}</td>
                    @elseif ($t === 'date')
                        <td style="white-space:nowrap">{{ $v?->format('M j, Y') }}</td>
                    @elseif ($t === 'badge')
                        <td><span class="badge {{ $v }}">{{ $v }}</span></td>
                    @else
                        <td>
                            @if ($loop->index === collect($res::columns())->search(fn ($x) => ($x['type'] ?? 'text') === 'text') && $editUrl)
                                <a href="{{ $editUrl }}" class="title clip">{{ $v }}</a>
                            @else
                                <span class="clip">{{ is_array($v) ? implode(', ', $v) : $v }}</span>
                            @endif
                        </td>
                    @endif
                @endforeach
                <td>
                    <div class="row-actions">
                        @if ($url = $res::viewUrl($item))<a href="{{ $url }}" target="_blank" title="View on site"><x-icon name="external" size="14" /></a>@endif
                        @if ($editUrl)<a href="{{ $editUrl }}" title="Edit"><x-icon name="edit" size="14" /></a>@endif
                        @if ($res::$canDelete)
                            <form method="POST" action="{{ route('admin.resource.destroy', [$slug, $item->getKey()]) }}" onsubmit="return confirm('Delete this {{ strtolower($res::$singular) }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button title="Delete"><x-icon name="trash" size="14" /></button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
{{ $items->onEachSide(1)->links('admin.partials.pagination') }}
@endsection
