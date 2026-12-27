@extends('layouts.app')
@section('title', $item->seo_title ?: $item->title.' | Moonshine Technology')
@section('description', $item->seo_description ?: ($item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 155)))
@section('canonical', $item->canonical_url ?: url()->current())
@section('robots', $item->robots_index ? 'index, follow' : 'noindex, nofollow')
@section('og_image', $item->featured_image ? asset('storage/'.$item->featured_image) : ($siteSettings['default_og_image'] ?? 'https://moonshinetechnology.com.np/assets/og-nagarik-wadapatra.jpg'))
@section('content')
<article class="mx-auto max-w-4xl px-6 py-16">
<p class="text-xs font-extrabold uppercase tracking-widest text-orange-600">{{ $kind }} @if($item->category) · {{ $item->category }} @endif</p>
<h1 class="mt-4 text-4xl font-extrabold leading-tight sm:text-5xl">{{ $item->title }}</h1>
@if($item->excerpt)<p class="mt-6 text-xl leading-8 text-stone-600">{{ $item->excerpt }}</p>@endif
@if($item->featured_image)<img src="{{ asset('storage/'.$item->featured_image) }}" alt="{{ $item->title }}" class="mt-8 max-h-[520px] w-full rounded-3xl object-cover">@endif
@if($kind==='Article' && $item->published_at)<p class="mt-5 text-sm text-stone-500">Published {{ $item->published_at->format('F j, Y') }}</p>@endif
@if(is_array($item->features) && count($item->features))<section class="mt-8"><h2 class="text-xl font-extrabold">Features</h2><ul class="mt-4 list-disc space-y-2 pl-6 text-stone-700">@foreach($item->features as $feature)<li>{{ $feature }}</li>@endforeach</ul></section>@endif
<div class="mt-8 whitespace-pre-line text-base leading-8 text-stone-700">{{ $item->body }}</div>
@if($kind==='Product')<div class="mt-10 flex flex-wrap gap-4">@if($item->demo_url)<a href="{{ $item->demo_url }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-orange-600 px-6 py-3 font-bold text-white">View demo ↗</a>@endif<a href="{{ route('contact') }}" class="rounded-full border border-orange-200 px-6 py-3 font-bold">Request a demo</a></div>@endif
<a href="{{ $kind==='Product' ? route('products') : ($kind==='Article' ? route('blog') : route('home')) }}" class="mt-12 inline-block font-bold text-orange-700">← Back to {{ $kind==='Product' ? 'products' : ($kind==='Article' ? 'news' : 'home') }}</a>
</article>
@endsection
