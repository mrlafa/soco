<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index(): View
    {
        return view('brands.index', ['brands' => auth()->user()->brands()->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('brands.create', ['brand' => new Brand()]);
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brand-logos', 'public');
        }

        $brand = Brand::create($data);

        return redirect()->route('brands.show', $brand)->with('status', 'Brand created.');
    }

    public function show(Brand $brand): View
    {
        $this->authorize('view', $brand);

        return view('brands.show', compact('brand'));
    }

    public function edit(Brand $brand): View
    {
        $this->authorize('update', $brand);

        return view('brands.edit', compact('brand'));
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $request->file('logo')->store('brand-logos', 'public');
        }

        $brand->update($data);

        return redirect()->route('brands.show', $brand)->with('status', 'Brand updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $this->authorize('delete', $brand);
        $brand->delete();

        return redirect()->route('brands.index')->with('status', 'Brand deleted.');
    }
}
