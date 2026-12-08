@if ($testimonials->isNotEmpty())
<section class="section bg-soft">
    <div class="container testi">
        <div class="testi-collage">
            <img class="t1" src="{{ media(setting('why_image_1')) }}" alt="" loading="lazy">
            <img class="t2" src="{{ media(setting('hero2_image_2')) }}" alt="" loading="lazy">
            <img class="t3" src="{{ media(setting('why_image_2')) }}" alt="" loading="lazy">
        </div>
        <div>
            @include('partials.sec-title', ['sub' => 'Testimonials', 'title' => 'What Travelers Say'])
            <div class="slider cols-1" data-slider>
                <div class="slider-track">
                    @foreach ($testimonials as $t)
                        <div class="quote-block">
                            @if ($t->photo)<img class="avatar" src="{{ media($t->photo) }}" alt="{{ $t->name }}" loading="lazy">@endif
                            <span class="mark">&rdquo;</span>
                            <blockquote>&ldquo;{{ $t->content }}&rdquo;</blockquote>
                            <cite>-By {{ $t->name }}@if($t->designation), {{ $t->designation }}@endif</cite>
                        </div>
                    @endforeach
                </div>
                <div class="dots"></div>
            </div>
        </div>
    </div>
</section>
@endif
