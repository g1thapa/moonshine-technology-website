<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteSettings['default_seo_title'] ?? 'Moonshine Technology')</title>
    <meta name="description" content="@yield('description', $siteSettings['default_seo_description'] ?? 'Moonshine Technology builds practical software and digital solutions for businesses and public institutions in Nepal.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Moonshine Technology">
    <meta property="og:title" content="@yield('title', $siteSettings['default_seo_title'] ?? 'Moonshine Technology')">
    <meta property="og:description" content="@yield('description', $siteSettings['default_seo_description'] ?? 'Practical software and digital solutions.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', ($siteSettings['default_og_image'] ?? 'https://moonshinetechnology.com.np/assets/og-nagarik-wadapatra.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteSettings['default_seo_title'] ?? 'Moonshine Technology')">
    <meta name="twitter:description" content="@yield('description', $siteSettings['default_seo_description'] ?? 'Practical software and digital solutions.')">
    <meta name="twitter:image" content="@yield('og_image', ($siteSettings['default_og_image'] ?? 'https://moonshinetechnology.com.np/assets/og-nagarik-wadapatra.jpg'))">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('head')
</head>
<body class="antialiased selection:bg-orange-500 selection:text-white">
<header class="sticky top-0 z-50 border-b border-orange-100 bg-white/90 backdrop-blur-md">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6">
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-orange-600 to-amber-500 text-xl font-extrabold text-white shadow-md shadow-orange-500/25">M</div>
            <div><span class="block text-lg font-extrabold tracking-tight leading-none text-stone-900">{{ $siteSettings['company_name'] ?? 'MOONSHINE TECHNOLOGY' }}</span></div>
        </a>
        <nav class="hidden items-center gap-7 text-sm font-semibold lg:flex">
            <a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About Us</a><a href="{{ route('products') }}">Our Products</a><a href="{{ route('services') }}">Services</a><a href="{{ route('clients') }}">Clients</a><a href="{{ route('contact') }}">Contact</a>
        </nav>
        <div class="flex items-center gap-3"><a href="{{ route('contact') }}" class="rounded-full btn-orange px-5 py-2.5 text-sm font-semibold text-white">Get Free Demo</a><button id="mobileMenuBtn" class="rounded-xl border border-orange-200 bg-orange-50 p-2 text-orange-600 lg:hidden" aria-label="Menu"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button></div>
    </div>
    <nav id="mobileMenu" class="hidden border-t border-orange-100 bg-white px-6 py-4 lg:hidden"><div class="flex flex-col gap-4 text-sm font-semibold"><a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About Us</a><a href="{{ route('products') }}">Our Products</a><a href="{{ route('services') }}">Services</a><a href="{{ route('clients') }}">Clients</a><a href="{{ route('contact') }}">Contact</a></div></nav>
</header>
<main>@yield('content')</main>
<footer class="mt-20 border-t border-orange-100 bg-white py-8 text-xs text-stone-500">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 sm:flex-row">
        <span class="font-medium">© {{ date('Y') }} {{ $siteSettings['company_name'] ?? 'Moonshine Technology' }}. {{ $siteSettings['footer_tagline'] ?? 'All Rights Reserved.' }}</span>
        <div class="flex flex-wrap gap-5 font-semibold text-stone-600"><a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About Us</a><a href="{{ route('products') }}">Our Products</a><a href="{{ route('services') }}">Services</a><a href="{{ route('clients') }}">Clients</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('privacy') }}">Privacy Policy</a></div>
        <div class="flex gap-4 font-semibold text-orange-700">
            @foreach(['facebook_url'=>'Facebook','instagram_url'=>'Instagram','linkedin_url'=>'LinkedIn','youtube_url'=>'YouTube'] as $key=>$label)
            <a href="{{ $siteSettings[$key] ?? '#' }}" class="{{ empty($siteSettings[$key]) ? 'hidden' : '' }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</footer>
<a href="https://wa.me/{{ preg_replace('/\\D+/', '', $siteSettings['whatsapp_number'] ?? '9779855029719') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with Moonshine Technology on WhatsApp" class="fixed bottom-6 right-6 z-50 rounded-full bg-[#25D366] px-5 py-3.5 font-bold text-white shadow-xl">WhatsApp</a>
<div class="fixed bottom-5 left-5 z-40 max-w-md rounded-2xl border border-orange-200 bg-white p-5 shadow-2xl {{ $showAnalyticsConsent ? '' : 'hidden' }}">
    <p class="font-bold text-stone-900">Help us improve this website</p>
    <p class="mt-2 text-xs leading-5 text-stone-600">Allow privacy-conscious analytics to measure page visits and referral campaigns. We do not store raw IP addresses. You can decline and still use the website.</p>
    <form method="POST" action="{{ route('analytics.consent') }}" class="mt-4 flex gap-3">
        @csrf
        <button name="consent" value="yes" class="rounded-lg bg-orange-600 px-4 py-2 text-xs font-bold text-white">Allow analytics</button>
        <button name="consent" value="no" class="rounded-lg border border-stone-300 px-4 py-2 text-xs font-bold text-stone-700">Decline</button>
    </form>
</div>
<script src="{{ asset('js/main.js') }}" defer></script>
@stack('scripts')
</body></html>
