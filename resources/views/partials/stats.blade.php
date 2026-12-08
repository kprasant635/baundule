<div class="stats">
    @foreach (range(1, 4) as $n)
        <div class="stat"><strong>{{ setting("stat_{$n}_value") }}+</strong><span>{{ setting("stat_{$n}_label") }}</span></div>
    @endforeach
</div>
