@extends('layouts.app')
@section('title', 'Services | Moonshine Technology')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto max-w-7xl px-5 py-20"><p class="font-bold brand-orange">OUR SERVICES</p><h1 class="mt-3 text-4xl font-extrabold">End-to-end IT and software engineering</h1><div class="mt-10 grid gap-5 md:grid-cols-3">@foreach (['Website design and development','Custom software development','Android application development','Database and system integration','Digital display solutions','IT consulting and support'] as $service)<div class="rounded-2xl border border-orange-100 bg-white p-6"><h2 class="text-xl font-bold">{{ $service }}</h2><p class="mt-3 text-sm text-stone-600">Talk to us about your requirements and implementation plan.</p></div>@endforeach</div></div></section>
@endsection
