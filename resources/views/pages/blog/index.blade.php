@extends('layouts.app')

@section('title', 'Blog — Hearts and Mind')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">Stories &amp; Updates</span>
        <h1>Our Blog</h1>
        <p>News, stories, and resources from the Hearts and Mind Foster Community.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            @forelse ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="card reveal" style="display:block;overflow:hidden;">
                    <div style="height:180px;margin:-2rem -2rem 1.2rem;background:var(--grad-brand);display:grid;place-items:center;overflow:hidden;">
                        @if ($post->cover_image)
                            <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:2.4rem;">📝</span>
                        @endif
                    </div>
                    <span class="eyebrow">{{ $post->published_at?->format('M j, Y') }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->displayExcerpt() }}</p>
                    <span class="card-link">Read more →</span>
                </a>
            @empty
                <div class="center" style="padding:3rem 0;grid-column:1/-1;">
                    <div style="font-size:3rem;">📝</div>
                    <h3 style="margin:.8rem 0;">No posts yet</h3>
                    <p class="section-lead" style="margin-inline:auto;">Check back soon for news and stories from our community.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination">{{ $posts->links() }}</div>
    </div>
</section>

@endsection
