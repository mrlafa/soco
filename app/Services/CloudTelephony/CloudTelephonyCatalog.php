<?php

namespace App\Services\CloudTelephony;

class CloudTelephonyCatalog
{
    public function products(): array
    {
        return [
            [
                'key' => 'ivr',
                'name' => 'IVR Solution',
                'description' => 'Route callers through customizable voice menus, departments, voicemail, queues, and transfers.',
                'features' => ['Extensions', 'Voicemail', '3 Way Calling', 'Call Transfers', 'Notifications', 'Personalized Messages'],
            ],
            [
                'key' => 'bulk_voice',
                'name' => 'Bulk Voice Calling',
                'description' => 'Run outbound voice campaigns with smart dialer workflows, broadcasting, and contact tracking.',
                'features' => ['Campaigns', 'Smart Dialer', 'Voice Broadcasting', 'Click-to-Call', 'Customer Details', 'Call Notes', 'Call Tagging'],
            ],
            [
                'key' => 'on_prem_ivr',
                'name' => 'On-Premises Office IVR',
                'description' => 'Connect office teams with extension routing, local transfer rules, and call activity logging.',
                'features' => ['Extensions', 'Call Transfers', 'Campaigns', 'Call Notes', 'Customer Details', 'Unlimited Concurrent Calls'],
            ],
            [
                'key' => 'bulk_sms',
                'name' => 'Bulk SMS & SMS API',
                'description' => 'Send compliant SMS campaigns, personalized templates, and transactional alerts.',
                'features' => ['Campaigns', 'Personalized Messages', 'Notifications', 'Customer Details', 'Smart Dialer'],
            ],
            [
                'key' => 'whatsapp',
                'name' => 'WhatsApp Business API Gateway',
                'description' => 'Manage WhatsApp templates, lead conversations, notifications, and customer records.',
                'features' => ['Personalized Messages', 'Notifications', 'Customer Details', 'Call Notes', 'Campaigns'],
            ],
            [
                'key' => 'analytics',
                'name' => 'Call Reporting and Analytics',
                'description' => 'Measure calls, campaigns, transfers, missed calls, notes, tags, and team performance.',
                'features' => ['Notifications', 'Customer Details', 'Call Transfers', 'Call Tagging', 'Call Notes'],
            ],
        ];
    }

    public function solutions(): array
    {
        return [
            'by_team' => ['Company-wide', 'Customer support', 'IT & Operations', 'Sales'],
            'by_industry' => ['Education & E-learning', 'Financial Services', 'Professional services', 'Software & Tech'],
            'by_use' => ['Remote Teams', 'Business Phone System'],
            'by_size' => ['Small businesses', 'Micro Business', 'Medium & Large businesses'],
        ];
    }
}
