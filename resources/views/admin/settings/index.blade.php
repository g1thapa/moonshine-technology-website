@extends('admin.layout')
@section('title','Website settings')
@section('content')
<h1 class="text-3xl font-extrabold">Website settings</h1><p class="mt-1 text-stone-500">Manage the public contact details, social links and default SEO values.</p>
<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-7 grid gap-6 lg:grid-cols-2">@csrf @method('PUT')
<section class="space-y-4 rounded-2xl border bg-white p-6"><h2 class="text-xl font-bold">Company information</h2>
@foreach(['company_name'=>'Company name','phone'=>'Phone','email'=>'Contact email','whatsapp_number'=>'WhatsApp number','head_office'=>'Head office address','branch_office'=>'Branch office address','working_hours'=>'Working hours','footer_tagline'=>'Footer tagline'] as $key=>$label)
<label class="block text-sm font-semibold">{{ $label }}<input name="{{ $key }}" value="{{ old($key,$settings[$key] ?? '') }}" class="mt-2 w-full rounded-xl border p-3"></label>
@endforeach
</section>
<section class="space-y-4 rounded-2xl border bg-white p-6"><h2 class="text-xl font-bold">Social media</h2>
@foreach(['facebook_url'=>'Facebook URL','instagram_url'=>'Instagram URL','linkedin_url'=>'LinkedIn URL','youtube_url'=>'YouTube URL'] as $key=>$label)
<label class="block text-sm font-semibold">{{ $label }}<input type="url" name="{{ $key }}" value="{{ old($key,$settings[$key] ?? '') }}" class="mt-2 w-full rounded-xl border p-3"></label>
@endforeach
<hr class="my-3"><h2 class="text-xl font-bold">Default SEO</h2>
<label class="block text-sm font-semibold">Default SEO title<input name="default_seo_title" maxlength="200" value="{{ old('default_seo_title',$settings['default_seo_title'] ?? '') }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="block text-sm font-semibold">Default Open Graph / social image URL<input type="url" name="default_og_image" value="{{ old('default_og_image',$settings['default_og_image'] ?? 'https://moonshinetechnology.com.np/assets/og-nagarik-wadapatra.jpg') }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="block text-sm font-semibold">Default SEO description<textarea name="default_seo_description" rows="4" maxlength="320" class="mt-2 w-full rounded-xl border p-3">{{ old('default_seo_description',$settings['default_seo_description'] ?? '') }}</textarea></label>
</section>
@if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700 lg:col-span-2">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="lg:col-span-2"><button class="rounded-xl bg-orange-600 px-6 py-3 font-bold text-white">Save website settings</button></div>
</form>
@endsection
