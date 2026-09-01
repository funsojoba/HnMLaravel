{{--
    Reusable testimonial grid.

    Usage:
        @include('partials.testimonials', ['testimonials' => [
            ['quote' => 'Quote text here.', 'name' => 'Full Name', 'role' => 'Role / relationship', 'rating' => 5],
            ...
        ]])

    'rating' is optional and defaults to 5 (out of 5) if omitted.
    'columns' is optional (1, 2, 3, or 4) and defaults to 3 — pick whichever divides
    your testimonial count most evenly (a single testimonial with columns=1 renders
    centered, not stretched full-width). Always exactly that many columns on
    desktop (unlike the site's other .grid-N helpers), collapsing to 1 on mobile.
--}}
<div class="testimonials-grid cols-{{ $columns ?? 3 }}">
    @foreach ($testimonials as $t)
        <div class="testimonial reveal">
            <div class="stars" aria-label="{{ $t['rating'] ?? 5 }} out of 5 stars">
                @for ($i = 0; $i < ($t['rating'] ?? 5); $i++)★@endfor
            </div>
            <p class="testimonial-quote">“{{ $t['quote'] }}”</p>
            <div class="testimonial-author">
                <span class="name">{{ $t['name'] }}</span>
                @if (! empty($t['role']))<span class="role">{{ $t['role'] }}</span>@endif
            </div>
        </div>
    @endforeach
</div>
