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

    'editable' + 'page' are optional — when 'editable' is true (admin, in edit
    mode), each card gets a delete button and an "Add a review" card is appended;
    $testimonials must then be real Testimonial models (so each has an id).
--}}
<div class="testimonials-grid cols-{{ $columns ?? 3 }}">
    @foreach ($testimonials as $t)
        <div class="testimonial reveal" @if ($editable ?? false) data-testimonial-card="{{ $t['id'] }}" data-testimonial-page="{{ $page }}" @endif>
            @if ($editable ?? false)
                <button type="button" class="testimonial-remove" data-testimonial-delete="{{ $t['id'] }}" aria-label="Remove this review">✕</button>
            @endif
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

    @if ($editable ?? false)
        <button type="button" class="testimonial testimonial-add" data-testimonial-add="{{ $page }}">
            <span class="testimonial-add-icon">+</span>
            <span>Add a review</span>
        </button>
    @endif
</div>
