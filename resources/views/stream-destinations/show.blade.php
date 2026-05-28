@extends('layouts.app')
@section('title', $streamDestination->name)
@section('content')
<div class="rounded border bg-white p-6"><p class="text-sm text-slate-500">{{ $streamDestination->brand->name }} / {{ $streamDestination->platform }}</p><p class="mt-4">RTMP URL: {{ $streamDestination->rtmp_url }}</p><p>Stream Key: {{ str_repeat('*', 12) }}</p><div class="mt-6 flex gap-3"><a href="{{ route('stream-destinations.edit',$streamDestination) }}" class="rounded border px-4 py-2 text-sm">Edit</a><form method="POST" action="{{ route('stream-destinations.destroy',$streamDestination) }}">@csrf @method('DELETE')<button class="rounded bg-red-600 px-4 py-2 text-sm text-white">Delete</button></form></div></div>
@endsection
