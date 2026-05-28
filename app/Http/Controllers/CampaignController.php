<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CampaignController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('campaigns.index', ['campaigns' => Campaign::with('brand')->whereIn('brand_id', $brandIds)->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('campaigns.create', ['campaign' => new Campaign(), 'brands' => auth()->user()->brands()->orderBy('name')->get()]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $campaign = Campaign::create($request->validated());

        return redirect()->route('campaigns.show', $campaign)->with('status', 'Campaign created.');
    }

    public function show(Campaign $campaign): View
    {
        $this->authorize('view', $campaign);

        return view('campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign): View
    {
        $this->authorize('update', $campaign);

        return view('campaigns.edit', ['campaign' => $campaign, 'brands' => auth()->user()->brands()->orderBy('name')->get()]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $campaign->update($request->validated());

        return redirect()->route('campaigns.show', $campaign)->with('status', 'Campaign updated.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->authorize('delete', $campaign);
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('status', 'Campaign deleted.');
    }
}
