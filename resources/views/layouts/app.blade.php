<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hearts and Mind — Support | Connect | Heal')</title>
    <meta name="description" content="@yield('meta_description', 'Hearts and Mind empowers foster parents, kinship caregivers and families with resources, relational guidance, and in-home support.')">
    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/site.css">
    @if (session()->has('admin_id'))
        <link rel="stylesheet" href="/css/content-editor.css">
        @if (request()->boolean('edit'))
            <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
        @endif
    @endif
</head>
<body>

@if (session()->has('admin_id'))
    @if (request()->boolean('edit'))
        <div class="editor-bar">
            <span>✎ Editing mode — click any highlighted section to edit it.</span>
            <a href="{{ url()->current() }}" class="editor-bar-exit">Exit editing mode</a>
        </div>
    @else
        <div class="editor-bar">
            <span>👀 You're viewing this page as an admin.</span>
            <a href="{{ request()->fullUrlWithQuery(['edit' => 1]) }}" class="editor-bar-exit">✎ Edit this page</a>
        </div>
    @endif
@endif

<header class="site-header">
    <div class="container nav-wrap">
        <a href="{{ route('home') }}" class="brand">
            <img src="/images/logo.png" alt="Hearts and Mind logo"
                 onerror="this.style.display='none'">
        </a>

        <button class="nav-burger" aria-label="Toggle menu" onclick="document.getElementById('navLinks').classList.toggle('open')">☰</button>

        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li class="dropdown">
                <button class="drop-toggle" type="button" onclick="this.parentElement.classList.toggle('open')">
                    About Us <span class="caret">▼</span>
                </button>
                <div class="drop-menu">
                    <a href="{{ route('about') }}">Our Story</a>
                    <a href="{{ route('about.mission') }}">Our Mission</a>
                    <a href="{{ route('about.vision') }}">Our Vision</a>
                    <a href="{{ route('about.values') }}">Values</a>
                    <a href="{{ route('about.leadership') }}">Leadership and Management</a>
                    <a href="{{ route('about.support-model') }}">Our Caregiver Support Model</a>
                </div>
            </li>
            <li><a href="{{ route('give-help') }}" class="{{ request()->routeIs('give-help') ? 'active' : '' }}">Get Involved</a></li>
            <li class="dropdown">
                <button class="drop-toggle" type="button" onclick="this.parentElement.classList.toggle('open')">
                    Our Programs <span class="caret">▼</span>
                </button>
                <div class="drop-menu">
                    <a href="{{ route('program', 'hearts-home-relief-support') }}">Home Management Program</a>
                    <a href="{{ route('program', 'heart-and-home-closet') }}">Heart and Home Closet</a>
                    <a href="{{ route('program', 'reflect-renew-workshops') }}">Reflect &amp; Renew Workshops</a>
                    <a href="{{ route('program', 'coaching-mentorship-program') }}">Coaching &amp; Mentorship Program</a>
                    <a href="{{ route('program', 'caregiver-circle') }}">Hearts and Mind Support Group</a>
                    <a href="{{ route('program', 'hearts-brunch-series') }}">Hearts &amp; Brunch Series</a>
                </div>
            </li>
            {{-- <li class="dropdown">
                <button class="drop-toggle" type="button" onclick="this.parentElement.classList.toggle('open')">
                    Our Community <span class="caret">▼</span>
                </button>
                <div class="drop-menu">
                    <a href="{{ route('community') }}">About Hearts &amp; Mind Brunches</a>
                </div>
            </li> --}}
            <li><a href="{{ route('chapters') }}" class="{{ request()->routeIs('chapters') ? 'active' : '' }}">Chapters</a></li>
            <li><a href="{{ route('impact') }}" class="{{ request()->routeIs('impact') ? 'active' : '' }}">Our Impact</a></li>
            <li><a href="{{ route('events') }}" class="{{ request()->routeIs('events') ? 'active' : '' }}">Events</a></li>
            <li><a href="{{ route('blog') }}" class="{{ request()->routeIs('blog', 'blog.*') ? 'active' : '' }}">Blog</a></li>
            <li><a href="{{ route('volunteer') }}" class="{{ request()->routeIs('volunteer') ? 'active' : '' }}">Volunteer</a></li>
            <li><a href="{{ route('donate') }}" class="nav-cta">Donate ♥</a></li>
        </ul>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer" id="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Start a Conversation</h4>
                <ul class="footer-list">
                    <li>✉️ <a href="mailto:info@heartsandmind.org">info@heartsandmind.org</a></li>
                    <li>✉️ <a href="mailto:heartsandmindfc@gmail.com">heartsandmindfc@gmail.com</a></li>
                    <li>📞 <a href="tel:+2893561874">(289) 356-1874</a></li>
                </ul>
            </div>
            <div>
                <h4>Visit Our Office</h4>
                <ul class="footer-list">
                    <li>📍 <x-editable key="footer.address" page="footer" type="richtext" tag="span">190 Harwood Avenue South<br>&nbsp;&nbsp;&nbsp;&nbsp;Ajax, ON L1S 2H6</x-editable></li>
                </ul>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul class="footer-list">
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('impact') }}">Our Impact</a></li>
                    <li><a href="{{ route('events') }}">Upcoming Events</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('volunteer') }}">Volunteer</a></li>
                    <li><a href="{{ route('donate') }}">Donate</a></li>
                </ul>
            </div>
            <div>
                <h4>Compliance</h4>
                <ul class="footer-list">
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                </ul>
                <h4 style="margin-top:1.4rem;">Find Us On</h4>
                <div class="social-row">
                    <x-editable-link key="footer.social.facebook" page="footer" href="#" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22 12.06C22 6.49 17.52 2 12 2S2 6.49 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.84c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.94Z"/></svg>
                    </x-editable-link>
                    <x-editable-link key="footer.social.instagram" page="footer" href="#" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.24 2.22.4.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.35 1.05.4 2.22.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.24 1.8-.4 2.22-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.05.35-2.22.4-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.24-2.22-.4a3.74 3.74 0 0 1-1.38-.9 3.74 3.74 0 0 1-.9-1.38c-.16-.42-.35-1.05-.4-2.22C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.24-1.8.4-2.22.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.05-.35 2.22-.4C8.42 2.17 8.8 2.16 12 2.16Zm0 1.62c-3.14 0-3.5.01-4.73.07-1 .05-1.5.21-1.86.35-.47.18-.8.4-1.15.75-.35.35-.57.68-.75 1.15-.14.36-.3.86-.35 1.86-.06 1.23-.07 1.59-.07 4.73s.01 3.5.07 4.73c.05 1 .21 1.5.35 1.86.18.47.4.8.75 1.15.35.35.68.57 1.15.75.36.14.86.3 1.86.35 1.23.06 1.59.07 4.73.07s3.5-.01 4.73-.07c1-.05 1.5-.21 1.86-.35.47-.18.8-.4 1.15-.75.35-.35.57-.68.75-1.15.14-.36.3-.86.35-1.86.06-1.23.07-1.59.07-4.73s-.01-3.5-.07-4.73c-.05-1-.21-1.5-.35-1.86a3.1 3.1 0 0 0-.75-1.15 3.1 3.1 0 0 0-1.15-.75c-.36-.14-.86-.3-1.86-.35-1.23-.06-1.59-.07-4.73-.07Zm0 4.12a4.1 4.1 0 1 1 0 8.2 4.1 4.1 0 0 1 0-8.2Zm0 1.62a2.48 2.48 0 1 0 0 4.96 2.48 2.48 0 0 0 0-4.96Zm5.23-3.19a.96.96 0 1 1-1.92 0 .96.96 0 0 1 1.92 0Z"/></svg>
                    </x-editable-link>
                    <x-editable-link key="footer.social.linkedin" page="footer" href="#" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.03-1.85-3.03-1.85 0-2.14 1.45-2.14 2.94v5.66H9.34V9h3.41v1.56h.05c.47-.9 1.64-1.85 3.38-1.85 3.61 0 4.28 2.38 4.28 5.47v6.27ZM5.34 7.43a2.07 2.07 0 1 1 0-4.14 2.07 2.07 0 0 1 0 4.14ZM7.12 20.45H3.56V9h3.56v11.45Z"/></svg>
                    </x-editable-link>
                    <x-editable-link key="footer.social.youtube" page="footer" href="#" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M23.5 7.2a2.9 2.9 0 0 0-2.04-2.05C19.68 4.6 12 4.6 12 4.6s-7.68 0-9.46.55A2.9 2.9 0 0 0 .5 7.2 30.5 30.5 0 0 0 0 12a30.5 30.5 0 0 0 .5 4.8 2.9 2.9 0 0 0 2.04 2.05c1.78.55 9.46.55 9.46.55s7.68 0 9.46-.55a2.9 2.9 0 0 0 2.04-2.05A30.5 30.5 0 0 0 24 12a30.5 30.5 0 0 0-.5-4.8ZM9.6 15.6V8.4L15.84 12 9.6 15.6Z"/></svg>
                    </x-editable-link>
                    <x-editable-link key="footer.social.tiktok" page="footer" href="#" aria-label="TikTok">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M16.6 2h-3.1v13.2a2.66 2.66 0 1 1-1.88-2.55v-3.14a5.79 5.79 0 1 0 5.07 5.75V8.4a7.1 7.1 0 0 0 4.17 1.34V6.6a4.2 4.2 0 0 1-4.26-4.6Z"/></svg>
                    </x-editable-link>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <x-editable key="footer.copyright" page="footer" type="text" tag="span">© {{ date('Y') }} HeartsandMind Inc, 1705794-6. All rights reserved.</x-editable>
            <x-editable key="footer.tagline" page="footer" type="text" tag="span">Support&nbsp;·&nbsp;Connect&nbsp;·&nbsp;Heal</x-editable>
        </div>
    </div>
</footer>

<script>
// Scroll-reveal animation
const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
@stack('scripts')

@if (request()->boolean('edit') && session()->has('admin_id'))
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script src="/js/content-editor.js"></script>
@endif
</body>
</html>
