<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Admin') | Moonshine CMS</title><script src="https://cdn.tailwindcss.com"></script><style>body{font-family:Arial,sans-serif}</style></head>
<body class="min-h-screen bg-stone-100 text-stone-800">
@php
$currentAdmin = request()->attributes->get('currentAdmin');
$can = fn ($permission) => $currentAdmin && ($currentAdmin->role === 'super_admin' || in_array('*', $currentAdmin->permissions ?? [], true) || in_array($permission, $currentAdmin->permissions ?? [], true));
@endphp
<div class="min-h-screen md:flex">
<aside class="w-full bg-stone-900 p-6 text-white md:min-h-screen md:w-64">
<a href="{{ route('admin.dashboard') }}" class="text-xl font-extrabold">MOONSHINE <span class="text-orange-400">CMS</span></a>
<nav class="mt-8 space-y-2 text-sm">
<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.dashboard') }}">Dashboard</a>
@if($can('inquiries.manage'))<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.inquiries.index') }}">Contact inquiries</a>@endif
@if($can('gallery.manage'))<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.gallery.index') }}">Gallery manager</a>@endif
@if($can('analytics.view'))<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.analytics') }}">Website analytics</a>@endif
@if($can('content.manage'))
<p class="px-3 pt-4 text-xs font-bold uppercase tracking-widest text-stone-400">Content</p>
@foreach (['pages'=>'Pages','products'=>'Products','services'=>'Services','clients'=>'Clients','projects'=>'Projects','testimonials'=>'Testimonials','posts'=>'Blog / News'] as $key=>$label)
<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.content.index',$key) }}">{{ $label }}</a>
@endforeach
@endif
@if($can('settings.manage'))<p class="px-3 pt-4 text-xs font-bold uppercase tracking-widest text-stone-400">Website</p><a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.settings') }}">Website settings</a>@endif
@if($can('users.manage'))<p class="px-3 pt-4 text-xs font-bold uppercase tracking-widest text-stone-400">Administration</p><a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('admin.users.index') }}">Admin users & permissions</a>@endif
<a class="block rounded-lg px-3 py-2 hover:bg-stone-700" href="{{ route('home') }}" target="_blank">View website ↗</a>
</nav>
<form method="POST" action="{{ route('admin.logout') }}" class="mt-10">@csrf<button class="rounded-lg border border-stone-600 px-3 py-2 text-sm">Sign out</button></form>
</aside>
<div class="min-w-0 flex-1"><header class="border-b bg-white px-6 py-4"><p class="text-sm text-stone-500">Moonshine Technology · Website administration · {{ $currentAdmin?->name }}</p></header>
<main class="mx-auto max-w-7xl p-6">@if(session('success'))<div class="mb-5 rounded-xl bg-green-50 p-4 text-green-800">{{ session('success') }}</div>@endif @yield('content')</main></div></div>
</body></html>
