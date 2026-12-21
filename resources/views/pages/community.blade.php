@extends('layouts.app')

@section('title', 'Our Community — Hearts and Mind')

@section('content')

<x-editable-bg key="community.hero.image" page="community" src="/images/community-hero.jpg" class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">Our Community</span>
        <x-editable key="community.hero.heading" page="community" type="text" tag="h1">About Hearts &amp; Mind Brunches</x-editable>
        <x-editable key="community.hero.intro" page="community" type="text" tag="p">Building connections, fostering hope, and creating lasting change for foster families.</x-editable>
    </div>
</x-editable-bg>

<section class="section">
    <div class="container" style="max-width:840px;">
        <x-editable key="community.intro.body" page="community" type="text" tag="p" class="reveal" style="font-size:1.08rem;color:var(--muted);">
            Our community gatherings are more than just meals — they're spaces where foster families find support,
            connection, and understanding. Through our Hearts &amp; Mind Brunches, we create opportunities for
            families to share experiences, build relationships, and access resources in a warm, welcoming environment.
        </x-editable>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="grid grid-3">
            <div class="card reveal">
                <div class="icon">🤝</div>
                <x-editable key="community.features.card1.title" page="community" type="text" tag="h3">Peer Support</x-editable>
                <x-editable key="community.features.card1.body" page="community" type="text" tag="p">Connect with other foster families who understand your journey and can offer guidance, empathy, and practical advice.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🍽️</div>
                <x-editable key="community.features.card2.title" page="community" type="text" tag="h3">Nourishing Meals</x-editable>
                <x-editable key="community.features.card2.body" page="community" type="text" tag="p">Enjoy delicious, culturally diverse meals prepared with love by our community volunteers and local partners.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">💝</div>
                <x-editable key="community.features.card3.title" page="community" type="text" tag="h3">Resource Access</x-editable>
                <x-editable key="community.features.card3.body" page="community" type="text" tag="p">Access information about local services, support programs, and community resources designed for foster families.</x-editable>
            </div>
        </div>
    </div>
</section>

<section class="section section-purple">
    <div class="container">
        <div class="center" style="margin-bottom:2.4rem;">
            <span class="eyebrow">What to Expect</span>
            <x-editable key="community.expect.heading" page="community" type="text" tag="h2" class="section-title">A welcoming atmosphere, every time</x-editable>
        </div>
        <div class="grid grid-2">
            <div class="card reveal">
                <x-editable key="community.expect.card1.title" page="community" type="text" tag="h3">Welcoming Atmosphere</x-editable>
                <x-editable key="community.expect.card1.body" page="community" type="text" tag="p">Our brunches are held in comfortable, family-friendly spaces where everyone feels at home — children welcome, always.</x-editable>
            </div>
            <div class="card reveal">
                <x-editable key="community.expect.card2.title" page="community" type="text" tag="h3">Real Connection</x-editable>
                <x-editable key="community.expect.card2.body" page="community" type="text" tag="p">No agendas or pressure: just warm conversation, shared stories, and a community that truly understands the caregiving journey.</x-editable>
            </div>
        </div>
        <div class="center" style="margin-top:2.4rem;">
            <a href="{{ route('events') }}" class="btn btn-purple">See Upcoming Brunches</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="center" style="margin-bottom:2.4rem;">
            <span class="eyebrow">Moments Together</span>
            <x-editable key="community.gallery.heading" page="community" type="text" tag="h2" class="section-title">From our Hearts &amp; Mind Brunches</x-editable>
        </div>
        <div class="grid grid-3">
            @foreach (['Brunch-1.jpg', 'Brunch-2.jpg', 'Brunch-4.jpg', 'Brunch-5.jpg', 'Brunch-6.jpg', 'Brunch-7.jpg'] as $photo)
                <div class="gallery-photo reveal">
                    <img src="/images/Brunch/{{ $photo }}" alt="Foster families gathered at a Hearts &amp; Mind Brunch">
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
