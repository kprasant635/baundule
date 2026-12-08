@if ($errors->getBag($bag ?? 'default')->any())
    <div class="alert">@foreach ($errors->getBag($bag ?? 'default')->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif
