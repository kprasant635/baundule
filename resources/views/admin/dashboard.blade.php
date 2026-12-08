@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div><h1>Welcome back, {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</h1><div class="sub">Here's what's happening on {{ setting('site_name') }}.</div></div>
    <div class="actions">
        <a href="{{ route('admin.resource.create', 'tours') }}" class="btn"><x-icon name="plus" size="15" /> New tour</a>
        <a href="{{ route('admin.resource.create', 'posts') }}" class="btn btn-light"><x-icon name="plus" size="15" /> New post</a>
    </div>
</div>

<div class="stats">
    @foreach ($stats as $s)
        <a href="{{ $s['url'] }}" class="stat"><small>{{ $s['label'] }}</small><b>{{ $s['value'] }}</b></a>
    @endforeach
</div>

<div class="dash">
    <div>
        <div class="card">
            <h3>Bookings, last 14 days</h3>
            @php $max = max(1, $chart->max('value')); @endphp
            <div class="chart">
                @foreach ($chart as $c)
                    <div class="col"><div class="bar" style="height:{{ max(2, $c['value'] / $max * 140) }}px" title="{{ $c['label'] }}: {{ $c['value'] }}">@if($c['value'])<span>{{ $c['value'] }}</span>@endif</div><small>{{ $c['label'] }}</small></div>
                @endforeach
            </div>
        </div>
        <div class="card" style="padding:0">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:18px 22px 4px"><h3 style="margin:0">Recent bookings</h3><a href="{{ route('admin.resource.index', 'bookings') }}" style="color:var(--p);font-weight:600;font-size:13px">View all</a></div>
            @if ($recent->isEmpty())
                <div class="empty">No bookings yet.</div>
            @else
            <div style="overflow-x:auto"><table>
                <thead><tr><th>Ref</th><th>Customer</th><th>Tour</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($recent as $b)
                    <tr>
                        <td><a href="{{ route('admin.resource.edit', ['bookings', $b->id]) }}" class="title">{{ $b->reference }}</a></td>
                        <td>{{ $b->name }}</td>
                        <td><span class="clip" style="max-width:200px">{{ $b->tour?->title }}</span></td>
                        <td>{{ $b->travel_date->format('M j') }}</td>
                        <td>{{ money($b->total, 2) }}</td>
                        <td><span class="badge {{ $b->status }}">{{ $b->status }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            @endif
        </div>
    </div>
    <div>
        <div class="card todo">
            <h3>Needs attention</h3>
            @foreach ($todo as $t)
                <a href="{{ $t['url'] }}"><span>{{ $t['label'] }}</span><b class="{{ $t['count'] ? 'hot' : '' }}">{{ $t['count'] }}</b></a>
            @endforeach
        </div>
        <div class="card todo">
            <h3>Most booked tours</h3>
            @forelse ($topTours as $t)
                <a href="{{ route('admin.resource.edit', ['tours', $t->id]) }}"><span class="clip" style="max-width:220px;display:block">{{ $t->title }}</span><b>{{ $t->bookings_count }}</b></a>
            @empty
                <div class="empty">No tours yet.</div>
            @endforelse
        </div>
        <div class="card">
            <h3>Quick links</h3>
            <div style="display:grid;gap:8px">
                <a href="{{ route('admin.settings', ['tab' => 'Home Page']) }}" class="btn btn-light">Edit home page</a>
                <a href="{{ route('admin.settings', ['tab' => 'General']) }}" class="btn btn-light">Logo, colours &amp; currency</a>
                <a href="{{ route('admin.resource.index', 'destinations') }}" class="btn btn-light">Manage destinations</a>
            </div>
        </div>
    </div>
</div>
@endsection
