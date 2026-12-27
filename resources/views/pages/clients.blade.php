@extends('layouts.app')
@section('title', 'Clients & Featured Deployments | Moonshine Technology')
@section('description', 'Digital infrastructure delivered to municipalities, hospitals, campuses, transport, retail and cooperatives across Nepal.')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto max-w-7xl px-6 py-16"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Our Clients</p><h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">Trusted by Government, Healthcare & Businesses</h1><p class="mt-5 max-w-3xl leading-7 text-stone-600">Delivering reliable digital infrastructure across Madhesh Province, Bagmati Province, and beyond.</p></div></section>
<section class="mx-auto max-w-7xl px-6 py-14"><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
@foreach([['25+ Municipalities & Wards','Digital Nagarik Wadapatra & Information Kiosks'],['Hospitals','Healthcare & Pharmacies, including Katari Hospital, Udayapur & regional clinics'],['Campuses','Schools & Colleges, including Dumarwana Multiple Campus & academic portals'],['Enterprise','Transport, Retail & Co-ops: fleet accounting, MRP displays & cooperative citizen charters']] as $group)<article class="rounded-2xl border border-orange-100 bg-white p-6"><h2 class="text-xl font-extrabold">{{ $group[0] }}</h2><p class="mt-3 text-sm leading-6 text-stone-600">{{ $group[1] }}</p></article>@endforeach
</div>
<h2 class="mt-14 text-2xl font-extrabold">Featured Deployments & Partners</h2>
@if($projects->isNotEmpty() || $clients->isNotEmpty())
<div class="mt-6 grid gap-5 md:grid-cols-3">@foreach($projects->merge($clients) as $entry)<article class="rounded-2xl border border-orange-100 p-6"><h3 class="font-bold">{{ $entry->title }}</h3><p class="mt-2 text-sm text-stone-600">{{ $entry->excerpt }}</p></article>@endforeach</div>
@else
<div class="mt-6 grid gap-5 md:grid-cols-3">@foreach([['25+ Local Municipalities','Digital Nagarik Wadapatra'],['Katari Hospital, Udayapur','Medicine Rate & Stock Display'],['Dumarwana Multiple Campus','Academic Web Portal'],['Shanimai Dhuwani Sewa','Transport Fleet ERP'],['Cooperatives & Ward Offices','Smart Kiosk & Information Displays']] as $entry)<article class="rounded-2xl border border-orange-100 bg-white p-6"><h3 class="font-bold">{{ $entry[0] }}</h3><p class="mt-2 text-sm text-stone-600">{{ $entry[1] }}</p></article>@endforeach</div>
@endif
</section>
@endsection
