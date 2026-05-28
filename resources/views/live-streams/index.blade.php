@extends('layouts.app')
@section('title', 'Live Streams')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('live-streams.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Stream</a></div>
<div class="overflow-hidden rounded border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Title</th><th class="px-4 py-3 text-left">Scheduled</th><th class="px-4 py-3 text-left">Status</th><th></th></tr></thead><tbody class="divide-y">@foreach($streams as $stream)<tr><td class="px-4 py-3">{{ $stream->title }}</td><td>{{ optional($stream->scheduled_at)->format('M j, Y H:i') }}</td><td><span class="badge bg-slate-100">{{ $stream->status }}</span></td><td class="px-4 text-right"><a class="underline" href="{{ route('live-streams.show',$stream) }}">Open</a></td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $streams->links() }}</div>
@endsection
