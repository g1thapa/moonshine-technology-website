@extends('layouts.app')
@section('title', 'IT & Software Engineering Services | Moonshine Technology')
@section('description', 'Custom Laravel ERP, Android kiosk apps, digital signage, institutional websites, automated bell systems and cloud hosting services.')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto max-w-7xl px-6 py-16"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Services</p><h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">End-to-End IT & Software Engineering Services</h1><p class="mt-5 max-w-3xl leading-7 text-stone-600">Custom software engineering, Android kiosk deployment, and hardware integration tailored for your organization.</p></div></section>
<section class="mx-auto max-w-7xl px-6 py-14"><div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
@if($services->isNotEmpty())
@foreach($services as $service)<article class="card-hover rounded-2xl border border-orange-100 bg-white p-7"><h2 class="text-xl font-extrabold">{{ $service->title }}</h2>@if($service->excerpt)<p class="mt-3 leading-7 text-stone-600">{{ $service->excerpt }}</p>@endif@if($service->body)<p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-600">{{ $service->body }}</p>@endif</article>@endforeach
@else
@foreach([
['01','Custom Web & ERP Development','Scalable PHP/Laravel web portals, accounting ERPs, inventory systems, and multi-branch management dashboards.'],
['02','Android & Kiosk App Development','Native Java/Android apps built for smart interactive panels, Amlogic media boxes, POS terminals, and mobile companions.'],
['03','Digital Signage & Interactive Boards','Turnkey supply, software integration, and remote cloud management for commercial displays and 75-inch smart boards.'],
['04','Institutional Websites & Portals','Modern, responsive websites for campuses, schools, hospitals, cooperatives, and corporate enterprises.'],
['05','Automated PA & Bell Systems','Smart scheduled audio bell and public address automation for schools, factories, and administrative complexes.'],
['06','Domain, Cloud Hosting & AMC','Managed cPanel/cloud servers, automated database backups, SSL security, and annual maintenance contracts.']
] as $service)<article class="card-hover rounded-2xl border border-orange-100 bg-white p-7"><p class="text-sm font-extrabold text-orange-600">{{ $service[0] }}</p><h2 class="mt-3 text-xl font-extrabold">{{ $service[1] }}</h2><p class="mt-3 leading-7 text-stone-600">{{ $service[2] }}</p></article>@endforeach
@endif
</div></section>
@endsection
