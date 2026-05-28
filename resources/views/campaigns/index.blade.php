@extends('layouts.app')
@section('title', 'Campaigns')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('campaigns.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Campaign</a></div>
<div class="overflow-hidden rounded border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Brand</th><th class="px-4 py-3 text-left">Status</th><th></th></tr></thead><tbody class="divide-y">@foreach($campaigns as $campaign)<tr><td class="px-4 py-3">{{ $campaign->name }}</td><td>{{ $campaign->brand->name }}</td><td><span class="badge bg-slate-100">{{ $campaign->status }}</span></td><td class="px-4 text-right"><a class="underline" href="{{ route('campaigns.show',$campaign) }}">Open</a></td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $campaigns->links() }}</div>
@endsection
