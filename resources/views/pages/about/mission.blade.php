@extends('layouts.app')

@section('title', 'Our Mission — About Hearts and Mind')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">Why We Exist</span>
        <x-editable key="about-mission.hero.heading" page="about-mission" type="text" tag="h1">Our Mission</x-editable>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('partials.about-subnav')
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container center" style="max-width:780px;">
        <x-editable key="about-mission.lead.body" page="about-mission" type="text" tag="p" class="section-lead reveal" style="font-size:1.25rem;color:var(--ink);margin-inline:auto;">
            At Hearts and Mind, we believe that supporting caregivers is one of the most powerful ways to change a
            child's life. Every caregiver who feels seen, supported, and empowered is better equipped to provide the
            stability, love, and guidance that children need to heal, grow, and thrive.
        </x-editable>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band reveal">
            <x-editable key="about-mission.cta.heading" page="about-mission" type="text" tag="h2">See the model behind our mission.</x-editable>
            <x-editable key="about-mission.cta.body" page="about-mission" type="text" tag="p">Explore how practical relief, emotional wellness, community connection, and caregiver growth come together to support every caregiver we serve.</x-editable>
            <a href="{{ route('about.support-model') }}" class="btn btn-gold">Our Caregiver Support Model</a>
        </div>
    </div>
</section>

@endsection
