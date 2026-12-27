@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-3xl font-extrabold">Dashboard</h1><p class="mt-1 text-stone-500">Welcome, {{ $admin?->name ?? 'Administrator' }}.</p></div><a href="{{ route('home') }}" target="_blank" class="rounded-xl bg-orange-600 px-4 py-3 text-sm font-bold text-white">Open website ↗</a></div>
<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
@foreach ([['Total inquiries',$stats['inquiries']],['New inquiries',$stats['unread']],['All content',$stats['content']],['Published content',$stats['published']],['Gallery images',$stats['gallery']],['Page views · 30 days',$stats['views']]] as $stat)
<div class="rounded-2xl border border-stone-200 bg-white p-6"><p class="text-sm text-stone-500">{{ $stat[0] }}</p><p class="mt-2 text-3xl font-extrabold">{{ $stat[1] === null ? '—' : number_format($stat[1]) }}</p></div>
@endforeach
</div>
@if($canInquiries)<div class="mt-8 rounded-2xl border border-stone-200 bg-white p-6"><h2 class="text-xl font-bold">Latest inquiries</h2><div class="mt-4 overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr class="border-b text-stone-500"><th class="py-3">Name</th><th>Phone</th><th>Service</th><th>Status</th><th>Date</th></tr></thead><tbody>@forelse($inquiries as $inquiry)<tr class="border-b last:border-0"><td class="py-3 font-semibold">{{ $inquiry->name }}</td><td>{{ $inquiry->phone }}</td><td>{{ $inquiry->service }}</td><td>{{ ucfirst($inquiry->status) }}</td><td>{{ $inquiry->created_at?->format('Y-m-d') }}</td></tr>@empty<tr><td colspan="5" class="py-6 text-center text-stone-500">No inquiries yet.</td></tr>@endforelse</tbody></table></div></div>@endif
<p class="mt-6 text-xs text-stone-500">CMS modules are being implemented in stages. Review each item before publishing it to the live website.</p>
@endsection
