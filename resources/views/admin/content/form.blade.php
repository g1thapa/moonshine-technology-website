@extends('admin.layout')
@section('title',$item->exists?'Edit content':'Add content')
@section('content')
<div class="mb-6"><a href="{{ route('admin.content.index',$type) }}" class="text-sm font-semibold text-orange-700">← Back to {{ $type }}</a><h1 class="mt-3 text-3xl font-extrabold">{{ $item->exists?'Edit':'Add' }} {{ rtrim(ucfirst($type),'s') }}</h1></div>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.content.update',[$type,$item]) : route('admin.content.store',$type) }}" class="grid gap-6 lg:grid-cols-3">@csrf @if($item->exists) @method('PUT') @endif
<div class="space-y-5 rounded-2xl border border-stone-200 bg-white p-6 lg:col-span-2">
<label class="block text-sm font-semibold">Title *<input name="title" required maxlength="200" value="{{ old('title',$item->title) }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="block text-sm font-semibold">URL slug<input name="slug" maxlength="220" value="{{ old('slug',$item->slug) }}" placeholder="Automatically generated from title" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="block text-sm font-semibold">Short description<textarea name="excerpt" rows="3" maxlength="500" class="mt-2 w-full rounded-xl border border-stone-300 p-3">{{ old('excerpt',$item->excerpt) }}</textarea></label>
<label class="block text-sm font-semibold">Main content<textarea name="body" rows="14" class="mt-2 w-full rounded-xl border border-stone-300 p-3">{{ old('body',$item->body) }}</textarea><span class="mt-1 block text-xs font-normal text-stone-500">Plain text for now. Rich text editor will be added in a later phase.</span></label>
</div>
<div class="space-y-5 rounded-2xl border border-stone-200 bg-white p-6">
<label class="block text-sm font-semibold">Category<input name="category" maxlength="120" value="{{ old('category',$item->category) }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="block text-sm font-semibold">Featured image<input name="featured_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm"><span class="mt-1 block text-xs font-normal text-stone-500">JPG, PNG or WebP · maximum 4 MB</span></label>
<label class="block text-sm font-semibold">Demo URL (optional)<input type="url" name="demo_url" value="{{ old('demo_url',$item->demo_url) }}" placeholder="https://..." class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="block text-sm font-semibold">Features (one per line)<textarea name="features" rows="5" class="mt-2 w-full rounded-xl border border-stone-300 p-3">{{ old('features',is_array($item->features)?implode("\n",$item->features):'') }}</textarea></label>
<label class="block text-sm font-semibold">Status<select name="status" class="mt-2 w-full rounded-xl border border-stone-300 p-3"><option value="draft" @selected(old('status',$item->status ?: 'draft')==='draft')>Draft</option><option value="published" @selected(old('status',$item->status)==='published')>Published</option></select></label>
<label class="block text-sm font-semibold">Publish date<input type="datetime-local" name="published_at" value="{{ old('published_at',$item->published_at?->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<hr>
<p class="font-bold">SEO settings</p>
<label class="block text-sm font-semibold">SEO title<input name="seo_title" maxlength="200" value="{{ old('seo_title',$item->seo_title) }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="block text-sm font-semibold">Meta description<textarea name="seo_description" rows="3" maxlength="320" class="mt-2 w-full rounded-xl border border-stone-300 p-3">{{ old('seo_description',$item->seo_description) }}</textarea></label>
<label class="block text-sm font-semibold">Canonical URL<input type="url" name="canonical_url" value="{{ old('canonical_url',$item->canonical_url) }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="robots_index" value="1" @checked(old('robots_index',$item->robots_index ?? true))> Allow search engines to index</label>
<button class="w-full rounded-xl bg-orange-600 px-5 py-3 font-bold text-white">Save content</button>
@if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
</div></form>
@endsection
