{{-- Floating white nav bar - capsule style with logo, links, search, CTA --}}
<header class="main-nav nav-floating">
    @php $profile = \App\Models\Profile::first(); @endphp
    <div class="nav-inner">
        <a href="{{ url('/') }}" class="nav-logo">
            <span class="logo-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo" class="nav-logo-img" style="border-radius: 50%; object-fit: cover;"></span>
            <span class="logo-text">{{ explode(' ', $profile->name ?? 'G - ASARE')[0] }} <span>{{ implode(' ', array_slice(explode(' ', $profile->name ?? 'G - ASARE'), 1)) }}</span></span>
        </a>
        <ul class="nav-links" id="nav-links">
            <li><a href="{{ route('about') }}" class="{{ request()->is('about', 'edu*', 'skills', 'journey') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('projects') }}" class="{{ request()->is('projects') ? 'active' : '' }}">Projects</a></li>
            <li><a href="{{ route('gallery') }}" class="{{ request()->is('gallery*') ? 'active' : '' }}">Gallery</a></li>
            <li><a href="{{ route('connect') }}" class="{{ request()->is('connect') ? 'active' : '' }}">Contact</a></li>
        </ul>
        <div class="nav-actions">
            <a href="{{ route('connect') }}" class="nav-cta">Get Started <i class="fas fa-arrow-right"></i></a>
        </div>
        <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>
</header>
