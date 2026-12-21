@extends('layouts.app')

@section('title', 'Our Impact — Hearts and Mind')

@section('content')

<section class="page-hero has-slider">
    <div class="slider slider--fast">
        <x-editable-image key="impact.hero.image1" page="impact" src="/images/Impact/1.jpg" alt="Hearts and Mind community impact" />
        <x-editable-image key="impact.hero.image2" page="impact" src="/images/Impact/2.jpg" alt="Hearts and Mind community impact" />
        <x-editable-image key="impact.hero.image3" page="impact" src="/images/Impact/3.jpg" alt="Hearts and Mind community impact" />
        <x-editable-image key="impact.hero.image4" page="impact" src="/images/Impact/4.jpg" alt="Hearts and Mind community impact" />
    </div>
    <div class="container">
        <span class="eyebrow" style="color:var(--gold-500);">Our Impact</span>
        <x-editable key="impact.hero.heading" page="impact" type="text" tag="h1">Measuring Impact Through People, Partnerships, and Purpose.</x-editable>
        <x-editable key="impact.hero.intro" page="impact" type="text" tag="p">Every number tells part of our story, but the true measure of our impact is found in caregivers who feel supported, volunteers who choose to serve, students who grow into compassionate professionals, and communities that come together to strengthen families.</x-editable>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="stats">
            <div class="stat reveal">
                <div class="num">12+</div>
                <div class="label">Impactful workshops and events hosted, including the Reflect and Renew Workshop Series, Hearts and Brunch Series, Building You, and other community initiatives.</div>
            </div>
            <div class="stat reveal">
                <div class="num">250+</div>
                <div class="label">Caregivers and community members engaged through workshops, events, wellness initiatives, and community gatherings.</div>
            </div>
            <div class="stat reveal">
                <div class="num">3</div>
                <div class="label">Countries reached through virtual programming and community engagement across Canada, the United States, Jamaica, and Nigeria.</div>
            </div>
            <div class="stat reveal">
                <div class="num">15+</div>
                <div class="label">Community partnerships established with organizations, businesses, educational institutions, guest speakers, and community groups.</div>
            </div>
            <div class="stat reveal">
                <div class="num">25+</div>
                <div class="label">Volunteers and student placement participants supporting our programs, events, and practical relief initiatives.</div>
            </div>
            <div class="stat reveal">
                <div class="num">8,000+</div>
                <div class="label">Volunteer service hours contributed in support of caregivers, families, and community programs.</div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="center" style="margin-bottom:2.6rem;">
            <span class="eyebrow">How We Measure It</span>
            <x-editable key="impact.measure.heading" page="impact" type="text" tag="h2" class="section-title">Impact in Every Direction</x-editable>
        </div>
        <div class="grid grid-2">
            <div class="card reveal">
                <div class="icon">💜</div>
                <x-editable key="impact.measure.card1.title" page="impact" type="text" tag="h3">Supporting Caregivers</x-editable>
                <x-editable key="impact.measure.card1.body" page="impact" type="text" tag="p">Our programs have created spaces where caregivers can find practical assistance, emotional encouragement, learning opportunities, and connection with people who understand the realities of caregiving. Through these supports, Hearts and Mind helps reduce isolation, promote wellbeing, and strengthen families.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🤝</div>
                <x-editable key="impact.measure.card2.title" page="impact" type="text" tag="h3">Building Community</x-editable>
                <x-editable key="impact.measure.card2.body" page="impact" type="text" tag="p">Our workshops, Hearts and Brunch gatherings, support groups, and community events bring people together in meaningful ways. These shared experiences create relationships, encourage peer support, and build a stronger network around caregivers.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🎓</div>
                <x-editable key="impact.measure.card3.title" page="impact" type="text" tag="h3">Developing Future Professionals</x-editable>
                <x-editable key="impact.measure.card3.body" page="impact" type="text" tag="p">Student placements and volunteers contribute their time, skills, and energy while gaining practical experience in community service. Through supervision, mentorship, and direct involvement in programs and operations, participants develop knowledge and confidence that they can carry into their future work.</x-editable>
            </div>
            <div class="card reveal">
                <div class="icon">🌐</div>
                <x-editable key="impact.measure.card4.title" page="impact" type="text" tag="h3">Working Together</x-editable>
                <x-editable key="impact.measure.card4.body" page="impact" type="text" tag="p">Partnerships with community organizations, educational institutions, businesses, professionals, and guest speakers expand what we are able to offer. These collaborations strengthen programs, increase access to resources, and help build a more connected system of support for caregivers.</x-editable>
            </div>
        </div>
    </div>
</section>

<section class="section" id="stories">
    <div class="container">
        <div class="center" style="max-width:780px;margin-inline:auto;margin-bottom:2.8rem;">
            <span class="eyebrow">Stories Behind the Numbers</span>
            <x-editable key="impact.stories.heading" page="impact" type="text" tag="h2" class="section-title">The human impact behind every number</x-editable>
            <x-editable key="impact.stories.body" page="impact" type="text" tag="p" class="section-lead reveal" style="margin-inline:auto;">
                Caregiver stories, volunteer experiences, reflections, and partner testimonials show the human impact
                behind every number. These stories help demonstrate how practical support, encouragement, and community
                can make caregiving more sustainable.
            </x-editable>
        </div>

        @include('partials.testimonials', ['testimonials' => [
            [
                'quote' => 'I left feeling lighter, more grounded, and encouraged to keep choosing myself too.',
                'name' => 'C. F.',
                'role' => 'Kinship Caregiver',
                'rating' => 5,
            ],
            [
                'quote' => "They relieved my stress!!! I don't have enough words.",
                'name' => 'Judith',
                'role' => 'Foster Parent',
                'rating' => 5,
            ],
            [
                'quote' => "Hearts and Mind is God's gift to foster parents.",
                'name' => 'June James',
                'role' => 'Foster Parent',
                'rating' => 5,
            ],
        ]])
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band reveal">
            <x-editable key="impact.cta.heading" page="impact" type="text" tag="h2">Be Part of the Next Number.</x-editable>
            <x-editable key="impact.cta.body" page="impact" type="text" tag="p">Every workshop attended, every volunteer who serves, every partner who gives, and every caregiver who joins our community becomes part of the Hearts and Mind story.</x-editable>
            <a href="{{ route('volunteer') }}" class="btn btn-light" style="margin-right:.6rem;">Volunteer With Us</a>
            <a href="{{ route('give-help') }}" class="btn btn-gold">Get Involved</a>
        </div>
    </div>
</section>

@endsection
