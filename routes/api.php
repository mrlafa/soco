<?php

use App\Http\Controllers\Api\AiReceptionistApiController;
use App\Http\Controllers\Api\CloudTelephonyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'throttle:60,1'])->group(function (): void {
    Route::get('/telephony/catalog', [CloudTelephonyController::class, 'catalog']);
    Route::get('/telephony/dashboard', [CloudTelephonyController::class, 'dashboard']);
    Route::post('/telephony/workspaces', [CloudTelephonyController::class, 'storeWorkspace']);
    Route::post('/telephony/ivr-menus', [CloudTelephonyController::class, 'storeIvr']);
    Route::post('/telephony/extensions', [CloudTelephonyController::class, 'storeExtension']);
    Route::post('/telephony/campaigns', [CloudTelephonyController::class, 'storeCampaign']);
    Route::post('/telephony/contacts', [CloudTelephonyController::class, 'storeContact']);
    Route::post('/telephony/call-notes', [CloudTelephonyController::class, 'storeNote']);
    Route::post('/telephony/message-templates', [CloudTelephonyController::class, 'storeTemplate']);
    Route::post('/telephony/notification-rules', [CloudTelephonyController::class, 'storeNotificationRule']);

    Route::post('/business/create', [AiReceptionistApiController::class, 'createBusiness']);
    Route::post('/business/update', [AiReceptionistApiController::class, 'updateBusiness']);
    Route::get('/business/{id}', [AiReceptionistApiController::class, 'showBusiness']);

    Route::post('/receptionist/create', [AiReceptionistApiController::class, 'createReceptionist']);
    Route::post('/receptionist/update', [AiReceptionistApiController::class, 'updateReceptionist']);
    Route::post('/receptionist/test', [AiReceptionistApiController::class, 'testReceptionist']);

    Route::get('/calls', [AiReceptionistApiController::class, 'calls']);
    Route::get('/calls/{id}', [AiReceptionistApiController::class, 'call']);

    Route::post('/notifications/send-email-summary', [AiReceptionistApiController::class, 'sendEmailSummary']);
    Route::post('/notifications/send-sms', [AiReceptionistApiController::class, 'sendSms']);

    Route::post('/appointments/create', [AiReceptionistApiController::class, 'createAppointment']);
    Route::post('/appointments/update', [AiReceptionistApiController::class, 'updateAppointment']);
    Route::post('/calendar/connect', [AiReceptionistApiController::class, 'connectCalendar']);

    Route::get('/chat/widget', [AiReceptionistApiController::class, 'chatWidget']);

    Route::post('/stripe/checkout', [AiReceptionistApiController::class, 'stripeCheckout']);
    Route::post('/stripe/portal', [AiReceptionistApiController::class, 'stripePortal']);

    Route::get('/admin/users', [AiReceptionistApiController::class, 'adminUsers']);
    Route::get('/admin/calls', [AiReceptionistApiController::class, 'adminCalls']);
    Route::get('/admin/subscriptions', [AiReceptionistApiController::class, 'adminSubscriptions']);
    Route::get('/admin/system-health', [AiReceptionistApiController::class, 'adminSystemHealth']);
});

Route::post('/chat/message', [AiReceptionistApiController::class, 'chatMessage'])->middleware('throttle:30,1');

Route::post('/twilio/incoming-call', [AiReceptionistApiController::class, 'incomingCall'])->middleware('twilio.signature');
Route::post('/twilio/call-status', [AiReceptionistApiController::class, 'callStatus'])->middleware('twilio.signature');
Route::post('/twilio/recording', [AiReceptionistApiController::class, 'recording'])->middleware('twilio.signature');
Route::post('/twilio/transcript', [AiReceptionistApiController::class, 'transcript'])->middleware('twilio.signature');

Route::post('/stripe/webhook', [AiReceptionistApiController::class, 'stripeWebhook'])->middleware('stripe.signature');
