@extends('layouts.app')

@section('title', 'Our Values — About Hearts and Mind')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">What Guides Us</span>
        <x-editable key="about-values.hero.heading" page="about-values" type="text" tag="h1">Our Values</x-editable>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('partials.about-subnav')
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="grid grid-3">
            <div class="card reveal">
                <div class="icon">🫶</div>
                <x-editable key="about-values.card1.title" page="about-values" type="text" tag="h3">Compassion</x-editable>
                <x-editable key="about-values.card1.body" page="about-values" type="text" tag="p">We meet caregivers with empathy, understanding, and respect.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🤝</div>
                <x-editable key="about-values.card2.title" page="about-values" type="text" tag="h3">Community</x-editable>
                <x-editable key="about-values.card2.body" page="about-values" type="text" tag="p">We believe meaningful relationships create lasting support.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">💪</div>
                <x-editable key="about-values.card3.title" page="about-values" type="text" tag="h3">Empowerment</x-editable>
                <x-editable key="about-values.card3.body" page="about-values" type="text" tag="p">We equip caregivers with practical tools, knowledge, and encouragement.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🌐</div>
                <x-editable key="about-values.card4.title" page="about-values" type="text" tag="h3">Collaboration</x-editable>
                <x-editable key="about-values.card4.body" page="about-values" type="text" tag="p">We work alongside organizations, volunteers, businesses, and community partners to strengthen caregiver support.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🌈</div>
                <x-editable key="about-values.card5.title" page="about-values" type="text" tag="h3">Inclusion</x-editable>
                <x-editable key="about-values.card5.body" page="about-values" type="text" tag="p">We welcome caregivers from every background and value diverse lived experiences.</x-editable>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band reveal">
            <x-editable key="about-values.cta.heading" page="about-values" type="text" tag="h2">Meet the people who live out these values.</x-editable>
            <x-editable key="about-values.cta.body" page="about-values" type="text" tag="p">Our leadership team, board and volunteers are the heart of Hearts and Mind Foster Community.</x-editable>
            <a href="{{ route('about.leadership') }}" class="btn btn-gold">Leadership &amp; Management</a>
        </div>
    </div>
</section>

@endsection
