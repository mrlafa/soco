<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSocialPostRequest;
use App\Http\Requests\UpdateSocialPostRequest;
use App\Models\Campaign;
use App\Models\SocialPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SocialPostController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('social-posts.index', ['socialPosts' => SocialPost::with(['brand', 'campaign'])->whereIn('brand_id', $brandIds)->latest()->paginate(15)]);
    }

    public function create(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('social-posts.create', [
            'socialPost' => new SocialPost(['status' => 'draft', 'approval_status' => 'pending']),
            'brands' => auth()->user()->brands()->orderBy('name')->get(),
            'campaigns' => Campaign::whereIn('brand_id', $brandIds)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSocialPostRequest $request): RedirectResponse
    {
        $post = SocialPost::create($request->validated());

        return redirect()->route('social-posts.show', $post)->with('status', 'Post created.');
    }

    public function show(SocialPost $socialPost): View
    {
        $this->authorize('view', $socialPost);

        return view('social-posts.show', compact('socialPost'));
    }

    public function edit(SocialPost $socialPost): View
    {
        $this->authorize('update', $socialPost);
        $brandIds = auth()->user()->brands()->pluck('id');

        return view('social-posts.edit', [
            'socialPost' => $socialPost,
            'brands' => auth()->user()->brands()->orderBy('name')->get(),
            'campaigns' => Campaign::whereIn('brand_id', $brandIds)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateSocialPostRequest $request, SocialPost $socialPost): RedirectResponse
    {
        $socialPost->update($request->validated());

        return redirect()->route('social-posts.show', $socialPost)->with('status', 'Post updated.');
    }

    public function destroy(SocialPost $socialPost): RedirectResponse
    {
        $this->authorize('delete', $socialPost);
        $socialPost->delete();

        return redirect()->route('social-posts.index')->with('status', 'Post deleted.');
    }
}
