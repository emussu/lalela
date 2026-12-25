<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WhatsAppWebhookController;
use App\Http\Controllers\SmsWebhookController;

Route::match(['get','post'], '/sms/webhook/receive-sms', [SmsWebhookController::class, 'handle']);

Route::match(['get', 'post'], '/whatsapp/webhook', [WhatsAppWebhookController::class, 'handle']);