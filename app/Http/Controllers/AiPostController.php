<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateAiPostRequest;
use App\Jobs\GenerateAiPostJob;
use App\Models\Brand;
use App\Models\SocialPost;
use App\Services\OpenAIContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class AiPostController extends Controller
{
    public function index(): View
    {
        return view('ai.index', ['brands' => auth()->user()->brands()->orderBy('name')->get()]);
    }

    public function generate(GenerateAiPostRequest $request, OpenAIContentService $service): JsonResponse
    {
        $brand = Brand::where('user_id', $request->user()->id)->findOrFail($request->integer('brand_id'));

        if ($request->boolean('async')) {
            GenerateAiPostJob::dispatch($brand->id, $request->user()->id, $request->validated());

            return response()->json(['queued' => true]);
        }

        $payload = $service->generate($brand, $request->validated(), $request->user()->id);

        if ($request->boolean('save_as_draft')) {
            $post = SocialPost::create($payload + [
                'brand_id' => $brand->id,
                'platform' => $request->validated('platform'),
                'content_type' => $request->validated('content_type'),
                'topic' => $request->validated('topic'),
                'status' => 'draft',
                'approval_status' => 'pending',
            ]);

            return response()->json(['data' => $payload, 'post_id' => $post->id]);
        }

        return response()->json(['data' => $payload]);
    }
}
