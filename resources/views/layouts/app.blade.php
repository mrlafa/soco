<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Nuvek Social AI') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <div class="min-h-screen lg:flex">
        <aside class="w-full border-b border-slate-200 bg-white lg:fixed lg:inset-y-0 lg:w-72 lg:border-b-0 lg:border-r">
            <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-6">
                <div class="grid h-9 w-9 place-items-center rounded bg-slate-900 text-sm font-bold text-white">N</div>
                <div>
                    <div class="font-bold">Nuvek Social AI</div>
                    <div class="text-xs text-slate-500">Social command center</div>
                </div>
            </div>
            @php
                $links = [
                    ['Dashboard', 'dashboard', 'dashboard'],
                    ['Brands', 'brands.index', 'brands.*'],
                    ['Campaigns', 'campaigns.index', 'campaigns.*'],
                    ['Posts', 'social-posts.index', 'social-posts.*'],
                    ['AI Generator', 'ai-generator.index', 'ai-generator.*'],
                    ['Calendar', 'calendar.index', 'calendar.*'],
                    ['Leads', 'leads.index', 'leads.*'],
                    ['Analytics', 'analytics.index', 'analytics.*'],
                    ['Stream Destinations', 'stream-destinations.index', 'stream-destinations.*'],
                    ['Live Streams', 'live-streams.index', 'live-streams.*'],
                ];
            @endphp
            <nav class="space-y-1 p-4">
                @foreach ($links as [$label, $route, $match])
                    <a href="{{ route($route) }}" class="block rounded px-3 py-2 text-sm font-medium {{ request()->routeIs($match) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>
        <div class="lg:ml-72 lg:flex-1">
            <header class="sticky top-0 z-10 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-6 backdrop-blur">
                <div>
                    <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500">Secure AI content, leads, analytics, and live broadcast operations.</p>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <span>{{ auth()->user()->name ?? 'User' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-100">Logout</button>
                    </form>
                </div>
            </header>
            <main class="mx-auto max-w-7xl p-6">
                @if (session('status'))
                    <div class="mb-6 rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
