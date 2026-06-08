<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IvrMenu;
use App\Models\TelephonyCallNote;
use App\Models\TelephonyCampaign;
use App\Models\TelephonyContact;
use App\Models\TelephonyExtension;
use App\Models\TelephonyMessageTemplate;
use App\Models\TelephonyNotificationRule;
use App\Models\TelephonyWorkspace;
use App\Services\CloudTelephony\CloudTelephonyCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CloudTelephonyController extends Controller
{
    public function catalog(CloudTelephonyCatalog $catalog): JsonResponse
    {
        return response()->json([
            'products' => $catalog->products(),
            'solutions' => $catalog->solutions(),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);

        return response()->json([
            'workspace' => $workspace->loadCount(['numbers', 'ivrMenus', 'extensions', 'campaigns', 'contacts']),
            'campaigns_by_status' => $workspace->campaigns()->get(['status'])->countBy('status'),
            'contacts' => $workspace->contacts()->latest()->limit(10)->get(),
            'campaigns' => $workspace->campaigns()->latest()->limit(10)->get(),
        ]);
    }

    public function storeWorkspace(Request $request): JsonResponse
    {
        $workspace = TelephonyWorkspace::create($request->validate([
            'name' => ['required', 'string', 'max:160'],
            'business_phone' => ['nullable', 'string', 'max:40'],
            'country' => ['required', 'string', 'size:2'],
            'timezone' => ['required', 'timezone'],
            'enabled_products' => ['nullable', 'array'],
        ]) + ['user_id' => $request->user()->id]);

        return response()->json(['workspace' => $workspace], 201);
    }

    public function storeIvr(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $ivr = $workspace->ivrMenus()->create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:160'],
            'welcome_prompt' => ['required', 'string', 'max:2000'],
            'after_hours_prompt' => ['nullable', 'string', 'max:2000'],
            'language' => ['required', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ]));

        foreach ($request->input('options', []) as $index => $option) {
            $ivr->options()->create([
                'digit' => (int) ($option['digit'] ?? $index + 1),
                'label' => strip_tags((string) ($option['label'] ?? 'Option')),
                'action' => $option['action'] ?? 'transfer',
                'target' => strip_tags((string) ($option['target'] ?? '')),
                'sort_order' => $index,
            ]);
        }

        return response()->json(['ivr' => $ivr->load('options')], 201);
    }

    public function storeExtension(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $extension = $workspace->extensions()->create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'extension_number' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:120'],
            'forward_to' => ['nullable', 'string', 'max:40'],
            'voicemail_enabled' => ['boolean'],
            'three_way_calling_enabled' => ['boolean'],
            'is_active' => ['boolean'],
        ]));

        return response()->json(['extension' => $extension], 201);
    }

    public function storeCampaign(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $campaign = $workspace->campaigns()->create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:160'],
            'type' => ['required', Rule::in(['voice_broadcast', 'smart_dialer', 'bulk_sms', 'whatsapp'])],
            'status' => ['required', Rule::in(['draft', 'scheduled', 'running', 'paused', 'completed', 'failed'])],
            'message' => ['nullable', 'string', 'max:10000'],
            'audio_url' => ['nullable', 'url', 'max:255'],
            'scheduled_at' => ['nullable', 'date'],
            'max_concurrent_calls' => ['required', 'integer', 'min:1', 'max:10000'],
        ]));

        return response()->json(['campaign' => $campaign], 201);
    }

    public function storeContact(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $contact = $workspace->contacts()->create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'name' => ['nullable', 'string', 'max:160'],
            'phone_number' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:160'],
            'custom_fields' => ['nullable', 'array'],
        ]));

        return response()->json(['contact' => $contact], 201);
    }

    public function storeNote(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $note = TelephonyCallNote::create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'call_log_id' => ['nullable', 'integer'],
            'contact_id' => ['nullable', 'integer'],
            'note' => ['required', 'string', 'max:10000'],
        ]) + ['user_id' => $request->user()->id]);

        if ($request->filled('tag_ids')) {
            $note->tags()->sync($request->input('tag_ids', []));
        }

        return response()->json(['note' => $note->load('tags')], 201);
    }

    public function storeTemplate(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $template = TelephonyMessageTemplate::create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'channel' => ['required', Rule::in(['sms', 'whatsapp', 'voice'])],
            'name' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:10000'],
            'variables' => ['nullable', 'array'],
            'is_active' => ['boolean'],
        ]));

        return response()->json(['template' => $template], 201);
    }

    public function storeNotificationRule(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $rule = TelephonyNotificationRule::create($request->validate([
            'workspace_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:160'],
            'event' => ['required', Rule::in(['missed_call', 'voicemail', 'campaign_completed', 'urgent_call', 'new_contact', 'call_tagged'])],
            'channel' => ['required', Rule::in(['email', 'sms', 'webhook'])],
            'destination' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]));

        return response()->json(['notification_rule' => $rule], 201);
    }

    protected function workspace(Request $request): TelephonyWorkspace
    {
        return TelephonyWorkspace::where('user_id', $request->user()->id)->findOrFail($request->integer('workspace_id'));
    }
}
