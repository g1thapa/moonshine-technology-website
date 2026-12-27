@extends('layouts.app')
@section('title', 'Digital Citizen Charter & Software Products | Moonshine Technology')
@section('description', 'Explore Digital Nagarik Wadapatra, Hospital Medicine Rate & Stock Display, Transport & Fleet Accounting ERP and Digital MRP & Thermal Label System.')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto max-w-7xl px-6 py-16"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Our Products</p><h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">Ready-to-Deploy Software Platforms</h1><p class="mt-5 max-w-3xl leading-7 text-stone-600">Filter by sector or explore our flagship software and digital display products.</p></div></section>
<section class="mx-auto max-w-7xl px-6 py-14">
@if($products->isNotEmpty())
<div class="grid gap-6 md:grid-cols-2">
@foreach($products as $product)
<article class="card-hover flex flex-col rounded-3xl border border-orange-100 bg-white p-7">
@if($product->featured_image)<img src="{{ asset('storage/'.$product->featured_image) }}" alt="{{ $product->title }}" class="mb-5 h-52 w-full rounded-2xl object-cover">@endif
@if($product->category)<p class="text-xs font-bold uppercase tracking-widest text-orange-600">{{ $product->category }}</p>@endif
<h2 class="mt-2 text-2xl font-extrabold">{{ $product->title }}</h2>
@if($product->excerpt)<p class="mt-3 leading-7 text-stone-600">{{ $product->excerpt }}</p>@endif
@if($product->body)<p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-600">{{ $product->body }}</p>@endif
<div class="mt-6 flex gap-5"><a href="{{ route('products.show',$product->slug) }}" class="font-bold text-orange-700">View details →</a><a href="{{ route('contact') }}" class="font-bold text-orange-700">Book Demo →</a></div>
</article>
@endforeach
</div>
@else
<div class="grid gap-6 md:grid-cols-2">
@foreach([
['Flagship • 25+ Municipalities','Digital Nagarik Wadapatra','Multi-municipality cloud portal + Android TV/Kiosk app featuring service fee directories, Nepali audio-video guides, representative profiles, scrolling notices, offline caching, and QR mobile viewing.','E-Governance','Web Portal + Android Kiosk'],
['Healthcare Suite','Hospital Medicine Rate & Stock Display','Real-time digital pharmacy display showing live medicine stock availability, MRP, hospital discounted rates, automated discount percentages, and QR lookup on hospital waiting screens.','Healthcare','Laravel Web + Smart TV Sync'],
['New Release • IRD Tax Ready','Transport & Fleet Accounting ERP','Complete trip-wise & truck-wise profit tracking, 13% VAT + 1.5% TDS freight billing, diesel mileage logs, driver bhatta & advances, party ledgers, cheque clearing, and bank EMI reports.','Transport & ERP','Web Portal + Owner Mobile View'],
['Retail & Hospitality','Digital MRP & Thermal Label System','Broadcast live product price lists to store LED TVs, CCTV monitors, and customer smartphones via QR codes—plus one-click thermal MRP barcode sticker label printing.','Retail & Signage','Retail, Pharmacy & Hotel Edition']
] as $product)
<article class="card-hover flex flex-col rounded-3xl border border-orange-100 bg-white p-7"><p class="text-xs font-bold uppercase tracking-widest text-orange-600">{{ $product[0] }} · {{ $product[3] }}</p><h2 class="mt-3 text-2xl font-extrabold">{{ $product[1] }}</h2><p class="mt-4 flex-1 leading-7 text-stone-600">{{ $product[2] }}</p><p class="mt-5 text-xs font-semibold text-stone-500">{{ $product[4] }}</p><a href="{{ route('contact') }}" class="mt-5 inline-flex font-bold text-orange-700">Book Demo →</a></article>
@endforeach
</div>
@endif
</section>
@endsection
