@extends('layouts.app')
@section('title', 'Contact Moonshine Technology')
@section('content')
<section class="bg-[#fdf8f2]"><div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 lg:grid-cols-2"><div><p class="font-bold brand-orange">CONTACT US</p><h1 class="mt-3 text-4xl font-extrabold">Let's build your next digital system.</h1><p class="mt-5 leading-7 text-stone-600">Tell us about your requirements. Our team will get back to you.</p><p class="mt-8 font-semibold">Email: mail@moonshinetechnology.com.np</p></div>
<form method="POST" action="{{ route('contact.store') }}" class="space-y-4 rounded-3xl border border-orange-100 bg-white p-8 shadow-xl shadow-orange-900/5">@csrf
@if (session('success'))<div role="status" class="rounded-xl bg-green-50 p-4 text-green-800">{{ session('success') }}</div>@endif
@if ($errors->any())<div role="alert" class="rounded-xl bg-red-50 p-4 text-red-800"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<label class="block text-sm font-semibold">Full name<input required name="name" value="{{ old('name') }}" maxlength="120" class="mt-2 w-full rounded-xl border border-orange-200 bg-[#fdf8f2] p-3"></label>
<label class="block text-sm font-semibold">Phone<input required name="phone" value="{{ old('phone') }}" maxlength="30" class="mt-2 w-full rounded-xl border border-orange-200 bg-[#fdf8f2] p-3"></label>
<label class="block text-sm font-semibold">Organization<input name="company" value="{{ old('company') }}" maxlength="160" class="mt-2 w-full rounded-xl border border-orange-200 bg-[#fdf8f2] p-3"></label>
<label class="block text-sm font-semibold">Interested service<select name="service" class="mt-2 w-full rounded-xl border border-orange-200 bg-[#fdf8f2] p-3"><option value="">Select a service</option>@foreach (['Digital Nagarik Wadapatra','Custom Web / Laravel Software','Android App / Smart Board Setup','Transport & Fleet Accounting ERP','Hospital Medicine Display System','Digital MRP & Thermal Label System'] as $service)<option @selected(old('service') === $service)>{{ $service }}</option>@endforeach</select></label>
<label class="block text-sm font-semibold">Message<textarea required name="message" rows="5" maxlength="5000" class="mt-2 w-full rounded-xl border border-orange-200 bg-[#fdf8f2] p-3">{{ old('message') }}</textarea></label>
<button class="w-full rounded-xl btn-orange px-6 py-3 font-bold text-white" type="submit">Send inquiry</button>
<p class="text-xs text-stone-500">By submitting this form, you agree that we may use your details to respond to your inquiry. See our <a class="underline" href="{{ route('privacy') }}">Privacy Policy</a>.</p>
</form></div></section>
@endsection
