@extends('layouts.app')
@section('title', $socialPost->topic ?: 'Post')
@section('content')
<div class="rounded border bg-white p-6"><div class="flex gap-2"><span class="badge bg-slate-100">{{ $socialPost->platform }}</span><span class="badge bg-blue-100 text-blue-800">{{ $socialPost->status }}</span></div><h2 class="mt-5 font-semibold">Hook</h2><p>{{ $socialPost->hook }}</p><h2 class="mt-5 font-semibold">Caption</h2><p class="whitespace-pre-line">{{ $socialPost->caption }}</p><h2 class="mt-5 font-semibold">CTA</h2><p>{{ $socialPost->cta }}</p><h2 class="mt-5 font-semibold">Hashtags</h2><p>{{ $socialPost->hashtags }}</p><div class="mt-6 flex gap-3"><a href="{{ route('social-posts.edit',$socialPost) }}" class="rounded border px-4 py-2 text-sm">Edit</a><form method="POST" action="{{ route('social-posts.destroy',$socialPost) }}">@csrf @method('DELETE')<button class="rounded bg-red-600 px-4 py-2 text-sm text-white">Delete</button></form></div></div>
@endsection
