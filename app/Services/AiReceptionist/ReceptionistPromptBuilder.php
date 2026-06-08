<?php

namespace App\Services\AiReceptionist;

use App\Models\AiReceptionistBusiness;

class ReceptionistPromptBuilder
{
    public function build(AiReceptionistBusiness $business): string
    {
        $business->loadMissing(['receptionist', 'knowledgeItems']);
        $receptionist = $business->receptionist;
        $knowledge = $business->knowledgeItems
            ->where('is_active', true)
            ->map(fn ($item): string => strtoupper($item->type).": {$item->title}\n{$item->content}")
            ->implode("\n\n");

        return trim(strtr(
            <<<'PROMPT'
You are {ReceptionistName}, a professional AI receptionist for {BusinessName}. Your job is to answer calls naturally, politely, and helpfully. Speak like a real receptionist. Keep answers short, clear, and conversational. Ask one question at a time. Collect caller name, phone number, reason for calling, and appointment preference when needed. Never claim to be human. If you do not know something, politely take a message and say the team will follow up. Follow the business rules and knowledge base exactly.

Business greeting:
{Greeting}

Business profile:
- Industry: {Industry}
- Website: {Website}
- Phone: {Phone}
- Time zone: {Timezone}
- Tone: {Tone}
- Language: {Language}

Business hours:
{BusinessHours}

Escalation and appointment rules:
- After-hours behavior: {AfterHoursBehavior}
- Transfer enabled: {TransferEnabled}
- Transfer number: {TransferNumber}
- Emergency keywords: {EmergencyKeywords}
- Appointment scheduling enabled: {AppointmentScheduling}

Knowledge base:
{KnowledgeBase}

Conversation policy:
- Identify caller intent as one of: sales, support, appointment, pricing, hours_location, urgent, spam, unknown.
- Capture name, phone, email when possible, reason for calling, and preferred appointment time when relevant.
- If a rule says to transfer, tell the caller you are connecting them and then trigger transfer_call.
- If appointment scheduling is enabled, offer available times and confirm one clear slot.
- End with a concise recap and next step.
PROMPT,
            [
                '{ReceptionistName}' => $receptionist?->name ?? 'Ava',
                '{BusinessName}' => $business->name,
                '{Greeting}' => $receptionist?->greeting_message ?? 'Thanks for calling. How can I help today?',
                '{Industry}' => $business->industry,
                '{Website}' => $business->website ?? 'Not provided',
                '{Phone}' => $business->phone_number,
                '{Timezone}' => $business->timezone,
                '{Tone}' => $receptionist?->tone_style ?? 'professional',
                '{Language}' => $receptionist?->language ?? 'en',
                '{BusinessHours}' => json_encode($receptionist?->business_hours ?? [], JSON_PRETTY_PRINT),
                '{AfterHoursBehavior}' => $receptionist?->after_hours_behavior ?? 'take_message',
                '{TransferEnabled}' => $receptionist?->transfer_enabled ? 'yes' : 'no',
                '{TransferNumber}' => $receptionist?->call_transfer_number ?? 'Not configured',
                '{EmergencyKeywords}' => implode(', ', $receptionist?->emergency_keywords ?? []),
                '{AppointmentScheduling}' => $receptionist?->appointment_scheduling_enabled ? 'yes' : 'no',
                '{KnowledgeBase}' => $knowledge !== '' ? $knowledge : 'No knowledge base configured yet.',
            ],
        ));
    }
}
