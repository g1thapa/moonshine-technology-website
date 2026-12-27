<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Moonshine Technology</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="flex min-h-screen items-center justify-center bg-[#fdf8f2] p-5">
<form method="POST" action="{{ route('admin.login.submit') }}" class="w-full max-w-md rounded-3xl border border-orange-100 bg-white p-8 shadow-xl">@csrf
<div class="mb-8"><p class="text-sm font-bold uppercase tracking-widest text-orange-600">Moonshine Technology</p><h1 class="mt-2 text-3xl font-extrabold">Admin sign in</h1><p class="mt-2 text-sm text-stone-500">Use your administrator account to manage website content.</p></div>
@if(session('error'))<p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</p>@endif
@if(session('success'))<p class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>@endif
@if($errors->any())<p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
<label class="mb-4 block text-sm font-semibold">Email<input name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<label class="mb-6 block text-sm font-semibold">Password<input name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-stone-300 p-3"></label>
<button class="w-full rounded-xl bg-orange-600 px-5 py-3 font-bold text-white hover:bg-orange-700">Sign in</button>
<a href="{{ route('home') }}" class="mt-5 block text-center text-sm text-stone-500">← Back to website</a>
</form></body></html>
