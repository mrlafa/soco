<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LiveStream;
use App\Models\SocialPost;
use App\Models\StreamDestination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $brandIds = $request->user()->brands()->pluck('id');

        return view('dashboard.index', [
            'cards' => [
                ['label' => 'Total Posts', 'value' => SocialPost::whereIn('brand_id', $brandIds)->count(), 'href' => route('social-posts.index')],
                ['label' => 'Draft Posts', 'value' => SocialPost::whereIn('brand_id', $brandIds)->where('status', 'draft')->count(), 'href' => route('social-posts.index')],
                ['label' => 'Approved Posts', 'value' => SocialPost::whereIn('brand_id', $brandIds)->where('approval_status', 'approved')->count(), 'href' => route('social-posts.index')],
                ['label' => 'Scheduled Posts', 'value' => SocialPost::whereIn('brand_id', $brandIds)->where('status', 'scheduled')->count(), 'href' => route('calendar.index')],
                ['label' => 'Published Posts', 'value' => SocialPost::whereIn('brand_id', $brandIds)->where('status', 'published')->count(), 'href' => route('social-posts.index')],
                ['label' => 'Total Leads', 'value' => Lead::whereIn('brand_id', $brandIds)->count(), 'href' => route('leads.index')],
                ['label' => 'Interested Leads', 'value' => Lead::whereIn('brand_id', $brandIds)->where('status', 'interested')->count(), 'href' => route('leads.index')],
                ['label' => 'Active Campaigns', 'value' => Campaign::whereIn('brand_id', $brandIds)->where('status', 'active')->count(), 'href' => route('campaigns.index')],
                ['label' => 'Live Streams Today', 'value' => LiveStream::whereIn('brand_id', $brandIds)->whereDate('scheduled_at', today())->count(), 'href' => route('live-streams.index')],
                ['label' => 'Active Stream Destinations', 'value' => StreamDestination::whereIn('brand_id', $brandIds)->where('is_active', true)->count(), 'href' => route('stream-destinations.index')],
            ],
        ]);
    }
}
