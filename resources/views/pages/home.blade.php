@extends('layouts.app')
@section('title', 'Digital Citizen Charter & Software Solutions | Moonshine Technology')
@section('description', 'Digital Citizen Charter, Nagarik Wadapatra, custom software, websites and Android solutions from Moonshine Technology.')
@section('content')
<section class="bg-gradient-to-b from-[#fdf8f2] to-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-24 lg:grid-cols-2">
        <div><p class="mb-4 font-bold uppercase tracking-widest brand-orange">Technology that works for you</p>
            <h1 class="text-4xl font-extrabold leading-tight text-stone-900 sm:text-6xl">Practical Digital Solutions for a Smarter Tomorrow.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-stone-600">We build software, websites and digital systems that help public institutions and businesses work better.</p>
            <div class="mt-8 flex flex-wrap gap-3"><a class="rounded-xl btn-orange px-6 py-3 font-bold text-white" href="{{ route('contact') }}">Discuss your project</a><a class="rounded-xl border border-orange-200 px-6 py-3 font-bold" href="{{ route('products') }}">Explore products</a></div>
        </div>
        <div class="rounded-3xl border border-orange-100 bg-white p-8 shadow-xl shadow-orange-900/5"><p class="text-sm font-bold brand-orange">OUR FOCUS</p><h2 class="mt-3 text-3xl font-extrabold">Digital transformation, made practical.</h2><ul class="mt-6 space-y-3 text-stone-600"><li>✓ Digital Citizen Charter & Nagarik Wadapatra</li><li>✓ Custom web and business software</li><li>✓ Android applications and smart displays</li><li>✓ IT consulting and implementation</li></ul></div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-16"><h2 class="text-3xl font-extrabold">Software platforms and services</h2><p class="mt-3 max-w-2xl text-stone-600">Explore our solutions or contact our team to discuss a system for your organization.</p>
<div class="mt-8 grid gap-5 md:grid-cols-3">
@foreach ([['Digital Citizen Charter','Digital public service information and citizen-facing displays.','products'],['Custom Software','Web applications and workflow systems tailored to your organization.','services'],['Android & Smart Displays','Android apps, TV displays and interactive digital boards.','products']] as $item)
<div class="rounded-2xl border border-orange-100 p-6"><h3 class="text-xl font-bold">{{ $item[0] }}</h3><p class="mt-3 text-sm leading-6 text-stone-600">{{ $item[1] }}</p><a class="mt-5 inline-block font-bold brand-orange" href="{{ route($item[2]) }}">Learn more →</a></div>
@endforeach
</div></section>
@endsection
