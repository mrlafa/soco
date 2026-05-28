<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\PostAnalytics;
use App\Models\SocialPost;
use Illuminate\Contracts\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $brandIds = auth()->user()->brands()->pluck('id');
        $postsByPlatform = SocialPost::whereIn('brand_id', $brandIds)
            ->get(['platform'])
            ->countBy('platform');
        $leadsByStatus = Lead::whereIn('brand_id', $brandIds)
            ->get(['status'])
            ->countBy('status');
        $engagement = PostAnalytics::whereHas('socialPost', fn ($query) => $query->whereIn('brand_id', $brandIds))
            ->orderBy('created_at')
            ->get()
            ->map(fn (PostAnalytics $metric): array => [
                'date' => $metric->created_at->format('Y-m-d'),
                'engagement_rate' => (float) $metric->engagement_rate,
            ]);

        return view('analytics.index', compact('postsByPlatform', 'leadsByStatus', 'engagement'));
    }
}
