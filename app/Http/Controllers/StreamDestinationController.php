<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStreamDestinationRequest;
use App\Http\Requests\UpdateStreamDestinationRequest;
use App\Models\StreamDestination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StreamDestinationController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('stream-destinations.index', [
            'streamDestinations' => StreamDestination::with('brand')->whereIn('brand_id', $brandIds)->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('stream-destinations.create', [
            'streamDestination' => new StreamDestination(['is_active' => true]),
            'brands' => auth()->user()->brands()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreStreamDestinationRequest $request): RedirectResponse
    {
        $destination = StreamDestination::create($request->validated() + ['is_active' => $request->boolean('is_active', true)]);

        return redirect()->route('stream-destinations.show', $destination)->with('status', 'Destination created.');
    }

    public function show(StreamDestination $streamDestination): View
    {
        $this->authorize('view', $streamDestination);

        return view('stream-destinations.show', compact('streamDestination'));
    }

    public function edit(StreamDestination $streamDestination): View
    {
        $this->authorize('update', $streamDestination);

        return view('stream-destinations.edit', [
            'streamDestination' => $streamDestination,
            'brands' => auth()->user()->brands()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateStreamDestinationRequest $request, StreamDestination $streamDestination): RedirectResponse
    {
        $streamDestination->update($request->validated() + ['is_active' => $request->boolean('is_active')]);

        return redirect()->route('stream-destinations.show', $streamDestination)->with('status', 'Destination updated.');
    }

    public function destroy(StreamDestination $streamDestination): RedirectResponse
    {
        $this->authorize('delete', $streamDestination);
        $streamDestination->delete();

        return redirect()->route('stream-destinations.index')->with('status', 'Destination deleted.');
    }
}
