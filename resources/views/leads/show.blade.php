@extends('layouts.app')
@section('title', $lead->name)
@section('content')
<div class="rounded border bg-white p-6"><p class="text-sm text-slate-500">{{ $lead->brand->name }} / {{ $lead->status }}</p><p class="mt-4">{{ $lead->email }} {{ $lead->phone }}</p><p class="mt-4">{{ $lead->notes }}</p><div class="mt-6 flex gap-3"><a href="{{ route('leads.edit',$lead) }}" class="rounded border px-4 py-2 text-sm">Edit</a><form method="POST" action="{{ route('leads.destroy',$lead) }}">@csrf @method('DELETE')<button class="rounded bg-red-600 px-4 py-2 text-sm text-white">Delete</button></form></div></div>
@endsection
