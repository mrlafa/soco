<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Nuvek Social AI</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="grid min-h-screen place-items-center bg-slate-950 p-6 text-slate-900">
    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md rounded bg-white p-8 shadow-xl">
        @csrf
        <h1 class="text-2xl font-bold">Nuvek Social AI</h1>
        <p class="mt-1 text-sm text-slate-500">Install Laravel Breeze auth controllers to activate login handling.</p>
        <label class="mt-6 block text-sm font-medium">Email</label>
        <input name="email" type="email" required class="mt-1 w-full rounded border-slate-300">
        <label class="mt-4 block text-sm font-medium">Password</label>
        <input name="password" type="password" required class="mt-1 w-full rounded border-slate-300">
        <button class="mt-6 w-full rounded bg-slate-900 px-4 py-2 font-semibold text-white">Sign in</button>
    </form>
</body>
</html>
