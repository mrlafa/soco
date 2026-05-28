<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('leads.index', ['leads' => Lead::with('brand')->whereIn('brand_id', $brandIds)->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('leads.create', ['lead' => new Lead(['status' => 'new']), 'brands' => auth()->user()->brands()->orderBy('name')->get()]);
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $lead = Lead::create($request->validated());

        return redirect()->route('leads.show', $lead)->with('status', 'Lead created.');
    }

    public function show(Lead $lead): View
    {
        $this->authorize('view', $lead);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        $this->authorize('update', $lead);

        return view('leads.edit', ['lead' => $lead, 'brands' => auth()->user()->brands()->orderBy('name')->get()]);
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validated());

        return redirect()->route('leads.show', $lead)->with('status', 'Lead updated.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->authorize('delete', $lead);
        $lead->delete();

        return redirect()->route('leads.index')->with('status', 'Lead deleted.');
    }
}
