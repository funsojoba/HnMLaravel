@extends('layouts.app')

@section('title', 'Privacy Policy — Hearts and Mind')

@section('content')

<section class="page-hero">
    <div class="container">
        <x-editable key="privacy.hero.heading" page="privacy" type="text" tag="h1">HeartsandMind Privacy Policy</x-editable>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="card" style="margin-bottom:1.2rem;">
            <x-editable key="privacy.intro.heading" page="privacy" type="text" tag="h3">Introduction</x-editable>
            <x-editable key="privacy.intro.body" page="privacy" type="richtext" tag="div">
                <p>HeartsandMind ("we", "us", or "our") is committed to protecting the privacy and security of your
                personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your
                information when you visit heartsandmind.org, submit forms to us, or otherwise interact with our services.</p>
            </x-editable>
        </div>

        <div class="card" style="margin-bottom:1.2rem;">
            <x-editable key="privacy.collect.heading" page="privacy" type="text" tag="h3">Information We Collect</x-editable>
            <x-editable key="privacy.collect.body" page="privacy" type="richtext" tag="div">
                <p>We collect information you provide directly to us — such as your name, email address, phone number,
                and home address when you fill out a form to request support, volunteer, or contact us. With your explicit
                consent, we may collect information necessary to provide our services.</p>
            </x-editable>
        </div>

        <div class="card" style="margin-bottom:1.2rem;">
            <x-editable key="privacy.use.heading" page="privacy" type="text" tag="h3">How We Use &amp; Share Information</x-editable>
            <x-editable key="privacy.use.body" page="privacy" type="richtext" tag="div">
                <p>We use your information to respond to requests, provide programs and services, and keep you informed.
                We work with trusted service providers (such as our payment processor and email service) who are bound by
                data protection agreements, and we may disclose information as required by law or to protect the safety
                of a child or vulnerable person.</p>
            </x-editable>
        </div>

        <div class="card" style="margin-bottom:1.2rem;">
            <x-editable key="privacy.social.heading" page="privacy" type="text" tag="h3">Social Media Interactions</x-editable>
            <x-editable key="privacy.social.body" page="privacy" type="richtext" tag="div">
                <p>Your interactions with us on social media platforms (including Instagram, Facebook, and LinkedIn)
                are also subject to this Privacy Policy.</p>
            </x-editable>
        </div>

        <div class="card">
            <x-editable key="privacy.contact.heading" page="privacy" type="text" tag="h3">Contact Us</x-editable>
            <x-editable key="privacy.contact.body" page="privacy" type="richtext" tag="div">
                <p>Questions about this policy? Contact us at
                <a href="mailto:info@heartsandmind.org">info@heartsandmind.org</a> or (289) 356-1874.</p>
            </x-editable>
        </div>
    </div>
</section>

@endsection
