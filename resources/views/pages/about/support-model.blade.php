@extends('layouts.app')

@section('title', 'Our Caregiver Support Model — About Hearts and Mind')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">How We Help</span>
        <x-editable key="about-support-model.hero.heading" page="about-support-model" type="text" tag="h1">Our Caregiver Support Model</x-editable>
        <x-editable key="about-support-model.hero.intro" page="about-support-model" type="text" tag="p">Rather than focusing on one challenge, our programs address the whole caregiving journey by combining practical support, emotional wellness, education, and community connection.</x-editable>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('partials.about-subnav')
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="grid grid-4">
            <div class="card reveal">
                <div class="icon">🏠</div>
                <x-editable key="about-support-model.card1.title" page="about-support-model" type="text" tag="h3">Practical Relief</x-editable>
                <x-editable key="about-support-model.card1.body" page="about-support-model" type="text" tag="p">Supporting caregivers through practical assistance and essential resources that reduce everyday stress and create space for what matters most.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🌿</div>
                <x-editable key="about-support-model.card2.title" page="about-support-model" type="text" tag="h3">Emotional Wellness</x-editable>
                <x-editable key="about-support-model.card2.body" page="about-support-model" type="text" tag="p">Creating opportunities for caregivers to rest, reflect, connect, and care for their own wellbeing through workshops, support groups, and wellness focused experiences.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">👥</div>
                <x-editable key="about-support-model.card3.title" page="about-support-model" type="text" tag="h3">Community Connection</x-editable>
                <x-editable key="about-support-model.card3.body" page="about-support-model" type="text" tag="p">Bringing caregivers together through meaningful relationships, shared experiences, and a supportive community that understands their journey.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🌱</div>
                <x-editable key="about-support-model.card4.title" page="about-support-model" type="text" tag="h3">Caregiver Growth</x-editable>
                <x-editable key="about-support-model.card4.body" page="about-support-model" type="text" tag="p">Providing education, mentorship, and practical tools that strengthen caregivers and build confidence throughout every stage of caregiving.</x-editable>
            </div>
        </div>
    </div>
</section>

<section class="section section-purple">
    <div class="container center">
        <span class="eyebrow">Every Stage of the Journey</span>
        <x-editable key="about-support-model.journey.heading" page="about-support-model" type="text" tag="h2" class="section-title">Supporting caregivers so they can continue providing safe, stable, and nurturing homes for children.</x-editable>
        <x-editable key="about-support-model.journey.body" page="about-support-model" type="text" tag="p" class="section-lead reveal" style="margin-inline:auto;">
            Whether caregivers need practical relief, emotional support, education, or connection, our programs
            provide opportunities to grow, recharge, and thrive.
        </x-editable>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <x-editable key="about-support-model.cta.heading" page="about-support-model" type="text" tag="h2">Ready to Get Started?</x-editable>
            <x-editable key="about-support-model.cta.body" page="about-support-model" type="text" tag="p">Whether you are looking for home support, education, or community, there is a place for you at Hearts and Mind Foster Community.</x-editable>
            <a href="{{ route('home') }}#get-in-touch" class="btn btn-light" style="margin-right:.6rem;">Request Support</a>
            <a href="{{ route('program', 'hearts-home-relief-support') }}" class="btn btn-gold">See Our Programs</a>
        </div>
    </div>
</section>

@endsection
