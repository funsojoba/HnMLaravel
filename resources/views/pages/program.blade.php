@extends('layouts.app')

@section('title', $program['title'].' — Hearts and Mind')

@section('content')

@php
    $isEditing = request()->boolean('edit') && session()->has('admin_id');
@endphp

<x-editable-bg key="program.{{ $slug }}.hero.image" page="program:{{ $slug }}" src="{{ $program['hero_image'] }}" class="page-hero">
    <div class="container">
        <x-editable key="program.{{ $slug }}.title" page="program:{{ $slug }}" type="text" tag="h1">{{ $program['title'] }}</x-editable>
        <x-editable key="program.{{ $slug }}.tagline" page="program:{{ $slug }}" type="text" tag="p">{{ $program['tagline'] }}</x-editable>
    </div>
</x-editable-bg>

<section class="section">
    <div class="container" style="max-width:840px;">
        <x-editable key="program.{{ $slug }}.intro" page="program:{{ $slug }}" type="text" tag="p" class="reveal" style="font-size:1.08rem;color:var(--muted);">{{ $program['intro'] }}</x-editable>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="grid grid-2">
            @foreach ($program['sections'] as $i => $sec)
                <div class="card reveal">
                    <x-editable key="program.{{ $slug }}.section{{ $i }}.heading" page="program:{{ $slug }}" type="text" tag="h3">{{ $sec['heading'] }}</x-editable>
                    <x-editable key="program.{{ $slug }}.section{{ $i }}.body" page="program:{{ $slug }}" type="richtext" tag="div" style="margin-top:.6rem;">
                        @if (isset($sec['text']))
                            <p>{{ $sec['text'] }}</p>
                        @endif
                        @if (isset($sec['list']))
                            <ul style="margin-top:.8rem;display:grid;gap:.55rem;list-style:none;padding-left:0;">
                                @foreach ($sec['list'] as $item)
                                    <li style="display:flex;gap:.6rem;color:var(--muted);"><span style="color:var(--purple-600);font-weight:800;">✓</span> {{ $item }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </x-editable>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if ($galleryImages->isNotEmpty() || $isEditing)
<section class="section section-alt">
    <div class="container">
        @include('partials.program-gallery', [
            'images' => $galleryImages,
            'program' => $slug,
            'title' => $program['title'],
            'editable' => $isEditing,
        ])
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty() || $isEditing)
<section class="section">
    <div class="container">
        <div class="center" style="margin-bottom:2.6rem;">
            <span class="eyebrow">Caregiver Voices</span>
            <h2 class="section-title">Real stories from {{ $program['title'] }}</h2>
        </div>
        @include('partials.testimonials', [
            'testimonials' => $testimonials,
            'editable' => $isEditing,
            'page' => "program:{$slug}",
            'columns' => $testimonials->count() <= 1 ? 1 : min($testimonials->count(), 3),
        ])
    </div>
</section>
@elseif (count($program['quotes']))
<section class="section">
    <div class="container">
        <div class="center" style="margin-bottom:2rem;">
            <span class="eyebrow">Caregiver Voices</span>
            <h2 class="section-title">Real stories from support visits</h2>
        </div>
        <div class="grid grid-2">
            @foreach ($program['quotes'] as $quote)
                <div class="quote reveal">{{ $quote }}</div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <x-editable key="program.{{ $slug }}.cta.heading" page="program:{{ $slug }}" type="text" tag="h2">{{ $program['tagline'] }}</x-editable>
            <x-editable key="program.{{ $slug }}.cta.body" page="program:{{ $slug }}" type="text" tag="p">We're here for you — reach out and our team will follow up as soon as possible.</x-editable>
            @if (isset($program['cta']['url']))
                <a href="{{ $program['cta']['url'] }}" target="_blank" rel="noopener" class="btn btn-gold">{{ $program['cta']['label'] }}</a>
            @else
                <a href="{{ route($program['cta']['route']) }}{{ $program['cta']['anchor'] ?? '' }}" class="btn btn-gold">{{ $program['cta']['label'] }}</a>
            @endif
            <a href="{{ route('home') }}#get-in-touch-contact" class="btn btn-light" style="margin-left:.6rem;">Contact Us</a>
            @if (isset($program['extra_cta']))
                <a href="{{ $program['extra_cta']['url'] }}" target="_blank" rel="noopener" class="btn btn-light" style="margin-left:.6rem;">{{ $program['extra_cta']['label'] }}</a>
            @endif
        </div>
    </div>
</section>

@endsection
