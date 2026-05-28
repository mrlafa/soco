<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLiveStreamRequest;
use App\Models\LiveStream;
use App\Models\StreamDestination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class LiveStreamController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('live-streams.index', ['streams' => LiveStream::with('brand')->whereIn('brand_id', $brandIds)->latest()->paginate(15)]);
    }

    public function create(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('live-streams.create', [
            'stream' => new LiveStream(['status' => 'idle']),
            'brands' => auth()->user()->brands()->orderBy('name')->get(),
            'destinations' => StreamDestination::whereIn('brand_id', $brandIds)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreLiveStreamRequest $request): RedirectResponse
    {
        $stream = LiveStream::create($request->safe()->except('destination_ids') + ['status' => 'idle']);
        $stream->streamDestinations()->syncWithPivotValues($request->validated('destination_ids'), ['status' => 'connected']);

        return redirect()->route('live-streams.show', $stream)->with('status', 'Stream created.');
    }

    public function show(LiveStream $stream): View
    {
        $this->authorize('view', $stream);

        return view('live-streams.show', ['stream' => $stream->load(['brand', 'streamDestinations'])]);
    }

    public function start(LiveStream $stream): RedirectResponse
    {
        $this->authorize('update', $stream);
        $stream->update(['status' => 'live', 'stream_started_at' => now(), 'stream_ended_at' => null]);
        $stream->streamDestinations()->each(fn (StreamDestination $destination) => $stream->streamDestinations()->updateExistingPivot($destination->id, ['status' => 'streaming']));
        Log::channel('daily')->info('Go Live event', ['user_id' => auth()->id(), 'live_stream_id' => $stream->id, 'brand_id' => $stream->brand_id, 'timestamp' => now()->toIso8601String()]);

        return back()->with('status', 'Stream is live.');
    }

    public function stop(LiveStream $stream): RedirectResponse
    {
        $this->authorize('update', $stream);
        $stream->update(['status' => 'ended', 'stream_ended_at' => now()]);
        $stream->streamDestinations()->each(fn (StreamDestination $destination) => $stream->streamDestinations()->updateExistingPivot($destination->id, ['status' => 'disconnected']));
        Log::channel('daily')->info('End Stream event', ['user_id' => auth()->id(), 'live_stream_id' => $stream->id, 'brand_id' => $stream->brand_id, 'timestamp' => now()->toIso8601String()]);

        return back()->with('status', 'Stream ended.');
    }

    public function destroy(LiveStream $stream): RedirectResponse
    {
        $this->authorize('delete', $stream);
        $stream->delete();

        return redirect()->route('live-streams.index')->with('status', 'Stream deleted.');
    }
}
