@extends('layouts.app')
@section('title', $brand->name)
@section('content')
<div class="rounded border border-slate-200 bg-white p-6"><dl class="grid gap-4 md:grid-cols-2">
<div><dt class="text-sm text-slate-500">Industry</dt><dd class="font-medium">{{ $brand->industry }}</dd></div>
<div><dt class="text-sm text-slate-500">Tone</dt><dd class="font-medium">{{ $brand->brand_tone }}</dd></div>
<div class="md:col-span-2"><dt class="text-sm text-slate-500">Description</dt><dd>{{ $brand->description }}</dd></div>
</dl><div class="mt-6 flex gap-3"><a href="{{ route('brands.edit',$brand) }}" class="rounded border px-4 py-2 text-sm font-semibold">Edit</a><form method="POST" action="{{ route('brands.destroy',$brand) }}">@csrf @method('DELETE')<button class="rounded bg-red-600 px-4 py-2 text-sm font-semibold text-white">Delete</button></form></div></div>
@endsection
