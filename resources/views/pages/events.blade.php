@extends('layouts.app')

@section('title', 'Upcoming Events — Hearts and Mind')

@section('content')

<x-editable-bg key="events.hero.image" page="events" src="/images/events-hero.jpg" class="page-hero">
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">What's Happening</span>
        <x-editable key="events.hero.heading" page="events" type="text" tag="h1">Upcoming Events</x-editable>
        <x-editable key="events.hero.intro" page="events" type="text" tag="p">Join us for our upcoming workshops, brunches, and support sessions designed specifically for foster parents and kinship caregivers.</x-editable>
    </div>
</x-editable-bg>

<section class="section">
    <div class="container">
        <div class="center reveal" style="max-width:760px;margin-inline:auto;margin-bottom:3rem;">
            <x-editable key="events.intro.heading" page="events" type="text" tag="h2" class="section-title">Bringing Our Community Together.</x-editable>
            <x-editable key="events.intro.body" page="events" type="richtext" tag="div" class="prose">
                <p class="section-lead" style="margin-inline:auto;">Our events create opportunities for caregivers, families, volunteers, professionals, and community members to learn, connect, celebrate, and grow together.</p>
                <p class="section-lead" style="margin-inline:auto;margin-top:.8rem;">From wellness workshops to signature annual events, every gathering strengthens our community.</p>
            </x-editable>
        </div>

        <div class="form-tabs">
            <button type="button" class="active" data-tab="upcomingEvents">Upcoming Events</button>
            <button type="button" data-tab="allEvents">All Events</button>
        </div>

        <div id="upcomingEvents" class="events-with-calendar">
            <div class="events-grid">
                @forelse ($upcomingEvents as $event)
                    @include('partials.event-card', ['event' => $event])
                @empty
                    <div class="center" style="padding:3rem 0;grid-column:1/-1;">
                        <div style="font-size:3rem;">📅</div>
                        <h3 style="margin:.8rem 0;">No upcoming events just yet</h3>
                        <p class="section-lead" style="margin-inline:auto;">Check back soon — new brunches, workshops and community gatherings are added regularly.</p>
                    </div>
                @endforelse
            </div>
            <div class="calendar-col">
                @include('partials.calendar')
            </div>
        </div>

        <div id="allEvents" class="events-grid" style="display:none;">
            @forelse ($allEvents as $event)
                @include('partials.event-card', ['event' => $event])
            @empty
                <div class="center" style="padding:3rem 0;grid-column:1/-1;">
                    <div style="font-size:3rem;">📅</div>
                    <h3 style="margin:.8rem 0;">No events yet</h3>
                    <p class="section-lead" style="margin-inline:auto;">Our past and upcoming events will show up here.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@push('scripts')
<script>
document.querySelectorAll('.form-tabs button').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.form-tabs button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('upcomingEvents').style.display = btn.dataset.tab === 'upcomingEvents' ? '' : 'none';
        document.getElementById('allEvents').style.display = btn.dataset.tab === 'allEvents' ? '' : 'none';
    });
});
</script>
@endpush

@endsection
