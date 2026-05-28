@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($cards as $card)
            <a href="{{ $card['href'] }}" class="rounded border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow">
                <div class="text-sm font-medium text-slate-500">{{ $card['label'] }}</div>
                <div class="mt-3 text-3xl font-bold">{{ number_format($card['value']) }}</div>
            </a>
        @endforeach
    </div>
@endsection
