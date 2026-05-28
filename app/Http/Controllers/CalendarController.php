<?php

namespace App\Http\Controllers;

use App\Models\LiveStream;
use App\Models\SocialPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(): View
    {
        return view('calendar.index');
    }

    public function events(Request $request): JsonResponse
    {
        $brandIds = $request->user()->brands()->pluck('id');
        $postEvents = SocialPost::whereIn('brand_id', $brandIds)
            ->whereNotNull('scheduled_at')
            ->get()
            ->map(fn (SocialPost $post): array => [
                'title' => $post->platform.' post: '.$post->topic,
                'start' => $post->scheduled_at?->toIso8601String(),
                'url' => route('social-posts.show', $post),
                'color' => '#2563eb',
            ]);
        $streamEvents = LiveStream::whereIn('brand_id', $brandIds)
            ->whereNotNull('scheduled_at')
            ->get()
            ->map(fn (LiveStream $stream): array => [
                'title' => 'Live: '.$stream->title,
                'start' => $stream->scheduled_at?->toIso8601String(),
                'url' => route('live-streams.show', $stream),
                'color' => '#dc2626',
            ]);

        return response()->json($postEvents->merge($streamEvents)->values());
    }
}
