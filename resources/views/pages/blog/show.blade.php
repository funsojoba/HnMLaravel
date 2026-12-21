@extends('layouts.app')

@section('title', $post->title.' — Hearts and Mind')
@section('meta_description', $post->displayExcerpt(160))

@section('content')

<section class="page-hero" @if ($post->cover_image) style="background: var(--grad-hero), url('{{ $post->cover_image }}') center/cover no-repeat;" @endif>
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">
            {{ $post->published_at?->format('F j, Y') }}
            @if ($post->author_name) &middot; {{ $post->author_name }} @endif
        </span>
        <h1>{{ $post->title }}</h1>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:760px;">
        <div class="prose reveal">
            {!! $post->content !!}
        </div>

        <div class="center" style="margin-top:2.6rem;">
            <a href="{{ route('blog') }}" class="btn btn-outline">← Back to Blog</a>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section section-alt">
    <div class="container">
        <div class="center" style="margin-bottom:2rem;">
            <span class="eyebrow">Keep Reading</span>
            <h2 class="section-title">More From the Blog</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($related as $r)
                <a href="{{ route('blog.show', $r) }}" class="card reveal" style="display:block;overflow:hidden;">
                    <div style="height:160px;margin:-2rem -2rem 1.2rem;background:var(--grad-brand);display:grid;place-items:center;overflow:hidden;">
                        @if ($r->cover_image)
                            <img src="{{ $r->cover_image }}" alt="{{ $r->title }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:2rem;">📝</span>
                        @endif
                    </div>
                    <h3>{{ $r->title }}</h3>
                    <span class="card-link">Read more →</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
