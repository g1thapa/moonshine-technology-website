<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Moonshine Technology')</title>
    <meta name="description" content="@yield('description', 'Moonshine Technology builds practical software and digital solutions for businesses and public institutions in Nepal.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Moonshine Technology')">
    <meta property="og:description" content="@yield('description', 'Practical software and digital solutions.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Plus Jakarta Sans',sans-serif}.brand-orange{color:#ea580c}.btn-orange{background:#ea580c}.btn-orange:hover{background:#c2410c}</style>
    @stack('head')
</head>
<body class="bg-white text-stone-800 antialiased">
<header class="sticky top-0 z-40 border-b border-orange-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-stone-900">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-xl text-white">M</span>
            <span>Moonshine <span class="brand-orange">Technology</span></span>
        </a>
        <nav class="hidden gap-6 text-sm font-semibold md:flex">
            <a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About</a>
            <a href="{{ route('products') }}">Products</a><a href="{{ route('services') }}">Services</a>
            <a href="{{ route('clients') }}">Clients</a><a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('blog') }}">Blog</a><a href="{{ route('contact') }}">Contact</a>
        </nav>
        <a href="{{ route('contact') }}" class="rounded-xl btn-orange px-4 py-2 text-sm font-bold text-white">Get in touch</a>
    </div>
</header>
<main>@yield('content')</main>
<footer class="mt-20 border-t border-orange-100 bg-[#fdf8f2]">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-10 text-sm text-stone-600 md:flex-row md:items-center md:justify-between">
        <p>© {{ date('Y') }} Moonshine Technology. We measure our success by your satisfaction.</p>
        <div class="flex gap-5"><a href="{{ route('privacy') }}">Privacy Policy</a><a href="mailto:mail@moonshinetechnology.com.np">mail@moonshinetechnology.com.np</a></div>
    </div>
</footer>
@stack('scripts')
</body></html>
