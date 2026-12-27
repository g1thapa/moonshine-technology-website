@extends('admin.layout')
@section('title',$item->exists?'Edit gallery image':'Upload gallery image')
@section('content')
<div class="mb-6"><a href="{{ route('admin.gallery.index') }}" class="text-sm font-semibold text-orange-700">← Back to gallery</a><h1 class="mt-3 text-3xl font-extrabold">{{ $item->exists?'Edit':'Upload' }} image</h1></div>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('admin.gallery.update',$item):route('admin.gallery.store') }}" class="max-w-2xl space-y-5 rounded-2xl border border-stone-200 bg-white p-6">@csrf @if($item->exists) @method('PUT') @endif
<label class="block text-sm font-semibold">Title *<input name="title" required maxlength="200" value="{{ old('title',$item->title) }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="block text-sm font-semibold">Alternative text<input name="alt_text" maxlength="250" value="{{ old('alt_text',$item->alt_text) }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="block text-sm font-semibold">Category<input name="category" maxlength="120" value="{{ old('category',$item->category) }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="block text-sm font-semibold">{{ $item->exists?'Replace image (optional)':'Images *' }}<input name="{{ $item->exists?'image':'images[]' }}" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" {{ $item->exists?'':'required multiple' }} class="mt-2 block w-full text-sm"><span class="mt-1 block text-xs font-normal text-stone-500">JPG, PNG or WebP · max 4 MB each · up to 20 images per upload</span></label>
<label class="block text-sm font-semibold">Display order<input type="number" min="0" max="100000" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="mt-2 w-full rounded-xl border p-3"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->is_published ?? true))> Visible on public gallery</label>
@if($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<button class="rounded-xl bg-orange-600 px-6 py-3 font-bold text-white">Save image</button></form>
@endsection
