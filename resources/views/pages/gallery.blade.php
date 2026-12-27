@extends('layouts.app')
@section('title', 'Project Gallery | Moonshine Technology')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto max-w-7xl px-6 py-16"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Gallery</p><h1 class="mt-3 text-4xl font-extrabold">Our Work in Pictures</h1><p class="mt-4 text-stone-600">Project deployments, products and technology in action.</p></div></section>
<section class="mx-auto max-w-7xl px-6 py-14">@if($gallery->isEmpty())<p class="text-stone-600">Gallery photos will be published here soon.</p>@else<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach($gallery as $photo)<figure class="overflow-hidden rounded-2xl border border-orange-100 bg-white"><img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->alt_text ?: $photo->title }}" class="h-64 w-full object-cover"><figcaption class="p-4 font-semibold">{{ $photo->title }}</figcaption></figure>@endforeach</div><div class="mt-8">{{ $gallery->links() }}</div>@endif</section>
@endsection
