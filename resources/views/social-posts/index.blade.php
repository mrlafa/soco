@extends('layouts.app')
@section('title', 'Posts')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('social-posts.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Post</a></div>
<div class="overflow-hidden rounded border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Platform</th><th class="px-4 py-3 text-left">Topic</th><th class="px-4 py-3 text-left">Status</th><th></th></tr></thead><tbody class="divide-y">@foreach($socialPosts as $socialPost)<tr><td class="px-4 py-3">{{ $socialPost->platform }}</td><td>{{ $socialPost->topic }}</td><td><span class="badge bg-slate-100">{{ $socialPost->status }}</span></td><td class="px-4 text-right"><a class="underline" href="{{ route('social-posts.show',$socialPost) }}">Open</a></td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $socialPosts->links() }}</div>
@endsection
