@extends('layouts.app')
@section('title', 'Brands')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('brands.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Brand</a></div>
<div class="overflow-hidden rounded border border-slate-200 bg-white">
<table class="min-w-full divide-y divide-slate-200 text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Industry</th><th class="px-4 py-3"></th></tr></thead><tbody class="divide-y divide-slate-100">
@foreach($brands as $brand)<tr><td class="px-4 py-3 font-medium">{{ $brand->name }}</td><td class="px-4 py-3">{{ $brand->industry }}</td><td class="px-4 py-3 text-right"><a class="text-slate-700 underline" href="{{ route('brands.show',$brand) }}">Open</a></td></tr>@endforeach
</tbody></table></div><div class="mt-4">{{ $brands->links() }}</div>
@endsection
