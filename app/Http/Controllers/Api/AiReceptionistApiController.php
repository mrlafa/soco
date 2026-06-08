<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiAppointment;
use App\Models\AiCallLog;
use App\Models\AiChatMessage;
use App\Models\AiChatWidget;
use App\Models\AiReceptionist;
use App\Models\AiReceptionistBusiness;
use App\Models\AiReceptionistKnowledgeItem;
use App\Models\AiSubscriptionPlan;
use App\Services\AiReceptionist\CallAnalysisService;
use App\Services\AiReceptionist\NotificationService;
use App\Services\AiReceptionist\ReceptionistPromptBuilder;
use App\Services\AiReceptionist\StripeBillingService;
use App\Services\AiReceptionist\TwilioVoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AiReceptionistApiController extends Controller
{
    public function createBusiness(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'industry' => ['required', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:40'],
            'timezone' => ['required', 'timezone'],
        ]);

        $business = AiReceptionistBusiness::create($data + [
            'user_id' => $request->user()->id,
            'twilio_phone_number' => config('services.twilio.phone_number'),
        ]);
        $business->receptionist()->create([
            'name' => 'Ava',
            'greeting_message' => 'Thanks for calling '.$business->name.'. How can I help today?',
        ]);
        $business->chatWidget()->create(['embed_key' => Str::uuid()->toString()]);

        return response()->json(['business' => $business->load(['receptionist', 'chatWidget'])], 201);
    }

    public function updateBusiness(Request $request): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $business->update($request->validate([
            'name' => ['sometimes', 'string', 'max:160'],
            'industry' => ['sometimes', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255'],
            'phone_number' => ['sometimes', 'string', 'max:40'],
            'timezone' => ['sometimes', 'timezone'],
            'onboarding_completed' => ['sometimes', 'boolean'],
        ]));

        return response()->json(['business' => $business->fresh(['receptionist', 'knowledgeItems', 'chatWidget'])]);
    }

    public function showBusiness(Request $request, int $id): JsonResponse
    {
        $business = AiReceptionistBusiness::where('user_id', $request->user()->id)
            ->with(['receptionist', 'knowledgeItems', 'chatWidget', 'subscription.plan'])
            ->findOrFail($id);

        return response()->json(['business' => $business]);
    }

    public function createReceptionist(Request $request): JsonResponse
    {
        return $this->upsertReceptionist($request, 201);
    }

    public function updateReceptionist(Request $request): JsonResponse
    {
        return $this->upsertReceptionist($request);
    }

    public function testReceptionist(Request $request, ReceptionistPromptBuilder $promptBuilder): JsonResponse
    {
        $business = $this->ownedBusiness($request)->load(['receptionist', 'knowledgeItems']);

        return response()->json([
            'prompt' => $promptBuilder->build($business),
            'sample_reply' => "Hi, this is {$business->receptionist->name} for {$business->name}. How can I help today?",
        ]);
    }

    public function calls(Request $request): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $calls = $business->callLogs()
            ->when($request->filled('intent'), fn ($query) => $query->where('intent', $request->string('intent')))
            ->when($request->filled('language'), fn ($query) => $query->where('language', $request->string('language')))
            ->latest()
            ->paginate(25);

        return response()->json($calls);
    }

    public function call(Request $request, int $id): JsonResponse
    {
        $business = $this->ownedBusiness($request);

        return response()->json(['call' => $business->callLogs()->with('appointment')->findOrFail($id)]);
    }

    public function incomingCall(Request $request, TwilioVoiceService $twilio): \Illuminate\Http\Response
    {
        $data = $request->validate([
            'CallSid' => ['required', 'string'],
            'From' => ['required', 'string'],
            'To' => ['required', 'string'],
        ]);
        $business = AiReceptionistBusiness::where('twilio_phone_number', $data['To'])->with('receptionist')->firstOrFail();
        $call = AiCallLog::firstOrCreate(
            ['twilio_call_sid' => $data['CallSid']],
            ['business_id' => $business->id, 'from_number' => $data['From'], 'to_number' => $data['To'], 'status' => 'in_progress']
        );

        return response($twilio->twimlForIncomingCall($business, $call), 200)->header('Content-Type', 'text/xml');
    }

    public function callStatus(Request $request): JsonResponse
    {
        $data = $request->validate([
            'CallSid' => ['required', 'string'],
            'CallStatus' => ['required', 'string'],
            'CallDuration' => ['nullable', 'integer'],
        ]);
        $call = AiCallLog::where('twilio_call_sid', $data['CallSid'])->firstOrFail();
        $call->update([
            'status' => $data['CallStatus'] === 'completed' ? 'completed' : 'failed',
            'duration_seconds' => (int) ($data['CallDuration'] ?? $call->duration_seconds),
        ]);

        return response()->json(['ok' => true]);
    }

    public function recording(Request $request): JsonResponse
    {
        $data = $request->validate(['CallSid' => ['required', 'string'], 'RecordingUrl' => ['required', 'url']]);
        AiCallLog::where('twilio_call_sid', $data['CallSid'])->update(['recording_url' => $data['RecordingUrl']]);

        return response()->json(['ok' => true]);
    }

    public function transcript(Request $request, CallAnalysisService $analysis, NotificationService $notifications): JsonResponse
    {
        $data = $request->validate([
            'CallSid' => ['required', 'string'],
            'SpeechResult' => ['nullable', 'string', 'max:20000'],
            'TranscriptionText' => ['nullable', 'string', 'max:20000'],
        ]);
        $call = AiCallLog::where('twilio_call_sid', $data['CallSid'])->with('business.receptionist')->firstOrFail();
        $call->update(['transcript' => trim(($call->transcript ?? '')."\n".($data['SpeechResult'] ?? $data['TranscriptionText'] ?? ''))]);
        $call->update($analysis->summarize($call->fresh()));
        $notifications->sendCallSummary($call->fresh('business.receptionist'));

        return response()->json(['call' => $call->fresh()]);
    }

    public function sendEmailSummary(Request $request, NotificationService $notifications): JsonResponse
    {
        $call = $this->ownedBusiness($request)->callLogs()->findOrFail($request->validate(['call_id' => ['required', 'integer']])['call_id']);
        $notifications->sendCallSummary($call->load('business.receptionist'));

        return response()->json(['ok' => true]);
    }

    public function sendSms(Request $request, TwilioVoiceService $twilio): JsonResponse
    {
        $data = $request->validate(['to' => ['required', 'string', 'max:40'], 'message' => ['required', 'string', 'max:800']]);
        $twilio->sendSms($data['to'], $data['message']);

        return response()->json(['ok' => true]);
    }

    public function createAppointment(Request $request): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $appointment = $business->appointments()->create($request->validate([
            'call_log_id' => ['nullable', 'integer'],
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'service' => ['nullable', 'string', 'max:160'],
            'starts_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:240'],
            'buffer_minutes' => ['nullable', 'integer', 'min:0', 'max:120'],
        ]));

        return response()->json(['appointment' => $appointment], 201);
    }

    public function updateAppointment(Request $request): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $appointment = $business->appointments()->findOrFail($request->integer('appointment_id'));
        $appointment->update($request->validate([
            'appointment_id' => ['required', 'integer'],
            'starts_at' => ['sometimes', 'date', 'after:now'],
            'status' => ['sometimes', Rule::in(['scheduled', 'confirmed', 'rescheduled', 'cancelled', 'completed'])],
        ]));

        return response()->json(['appointment' => $appointment->fresh()]);
    }

    public function connectCalendar(): JsonResponse
    {
        return response()->json(['url' => config('app.url').'/oauth/google-calendar']);
    }

    public function chatWidget(Request $request): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $widget = $business->chatWidget()->firstOrCreate(['business_id' => $business->id], ['embed_key' => Str::uuid()->toString()]);

        return response()->json([
            'widget' => $widget,
            'snippet' => '<script async src="'.config('app.url').'/widget.js" data-ai-receptionist="'.$widget->embed_key.'"></script>',
        ]);
    }

    public function chatMessage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'business_id' => ['nullable', 'integer', 'exists:ai_receptionist_businesses,id'],
            'embed_key' => ['nullable', 'string', 'exists:ai_chat_widgets,embed_key'],
            'session_id' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:4000'],
        ]);
        $business = isset($data['business_id'])
            ? AiReceptionistBusiness::with(['receptionist', 'knowledgeItems'])->findOrFail($data['business_id'])
            : AiChatWidget::where('embed_key', $data['embed_key'])->firstOrFail()->business()->with(['receptionist', 'knowledgeItems'])->firstOrFail();
        AiChatMessage::create(['business_id' => $business->id, 'session_id' => $data['session_id'], 'role' => 'visitor', 'message' => $data['message']]);
        $reply = 'Thanks. I captured that for '.$business->name.'. May I have your name and phone number?';
        AiChatMessage::create(['business_id' => $business->id, 'session_id' => $data['session_id'], 'role' => 'assistant', 'message' => $reply]);

        return response()->json(['reply' => $reply]);
    }

    public function stripeCheckout(Request $request, StripeBillingService $billing): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $plan = AiSubscriptionPlan::findOrFail($request->validate(['plan_id' => ['required', 'integer']])['plan_id']);

        return response()->json(['url' => $billing->checkoutUrl($business, $plan)]);
    }

    public function stripeWebhook(Request $request): JsonResponse
    {
        return response()->json(['received' => true, 'type' => $request->input('type')]);
    }

    public function stripePortal(): JsonResponse
    {
        return response()->json(['url' => config('app.url').'/billing?portal=not-configured']);
    }

    public function adminUsers(): JsonResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return response()->json(['users' => \App\Models\User::query()->latest()->limit(100)->get(['id', 'name', 'email', 'created_at'])]);
    }

    public function adminCalls(): JsonResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return response()->json(['calls' => AiCallLog::with('business')->latest()->limit(100)->get()]);
    }

    public function adminSubscriptions(): JsonResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return response()->json(['subscriptions' => \App\Models\AiBusinessSubscription::with(['business', 'plan'])->latest()->limit(100)->get()]);
    }

    public function adminSystemHealth(): JsonResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return response()->json([
            'database' => 'ok',
            'queue' => config('queue.default'),
            'twilio_configured' => (bool) config('services.twilio.sid'),
            'stripe_configured' => (bool) config('services.stripe.secret'),
            'openai_configured' => (bool) config('services.openai.api_key'),
        ]);
    }

    protected function ownedBusiness(Request $request): AiReceptionistBusiness
    {
        $businessId = $request->integer('business_id') ?: $request->integer('id');

        return AiReceptionistBusiness::where('user_id', $request->user()->id)->findOrFail($businessId);
    }

    protected function upsertReceptionist(Request $request, int $status = 200): JsonResponse
    {
        $business = $this->ownedBusiness($request);
        $data = $request->validate([
            'business_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:80'],
            'voice' => ['required', 'string', 'max:80'],
            'language' => ['required', 'string', 'max:20'],
            'greeting_message' => ['required', 'string', 'max:1000'],
            'tone_style' => ['required', Rule::in(['professional', 'friendly', 'luxury', 'casual', 'medical', 'real_estate', 'ecommerce', 'service_business'])],
            'call_script' => ['nullable', 'string', 'max:10000'],
            'business_hours' => ['nullable', 'array'],
            'after_hours_behavior' => ['required', 'string', 'max:120'],
            'emergency_keywords' => ['nullable', 'array'],
            'take_messages' => ['boolean'],
            'transfer_enabled' => ['boolean'],
            'call_transfer_number' => ['nullable', 'string', 'max:40'],
            'sms_notifications_enabled' => ['boolean'],
            'sms_notification_number' => ['nullable', 'string', 'max:40'],
            'email_summary_recipients' => ['nullable', 'array'],
            'appointment_scheduling_enabled' => ['boolean'],
            'call_recording_enabled' => ['boolean'],
            'data_retention_days' => ['integer', 'min:1', 'max:2555'],
        ]);
        $receptionist = AiReceptionist::updateOrCreate(['business_id' => $business->id], $data);

        return response()->json(['receptionist' => $receptionist], $status);
    }
}
