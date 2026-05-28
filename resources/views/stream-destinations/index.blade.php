@extends('layouts.app')
@section('title', 'Stream Destinations')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('stream-destinations.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Destination</a></div>
<div class="overflow-hidden rounded border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Platform</th><th class="px-4 py-3 text-left">Active</th><th></th></tr></thead><tbody class="divide-y">@foreach($streamDestinations as $streamDestination)<tr><td class="px-4 py-3">{{ $streamDestination->name }}</td><td>{{ $streamDestination->platform }}</td><td>{{ $streamDestination->is_active ? 'Yes' : 'No' }}</td><td class="px-4 text-right"><a class="underline" href="{{ route('stream-destinations.show',$streamDestination) }}">Open</a></td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $streamDestinations->links() }}</div>
@endsection
