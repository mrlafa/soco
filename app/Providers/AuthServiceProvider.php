<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LiveStream;
use App\Models\SocialPost;
use App\Models\StreamDestination;
use App\Policies\BrandPolicy;
use App\Policies\CampaignPolicy;
use App\Policies\LeadPolicy;
use App\Policies\LiveStreamPolicy;
use App\Policies\SocialPostPolicy;
use App\Policies\StreamDestinationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Brand::class => BrandPolicy::class,
        Campaign::class => CampaignPolicy::class,
        SocialPost::class => SocialPostPolicy::class,
        Lead::class => LeadPolicy::class,
        StreamDestination::class => StreamDestinationPolicy::class,
        LiveStream::class => LiveStreamPolicy::class,
    ];
}
