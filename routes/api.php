<?php

use App\Http\Controllers\Webhook\WhatsappController;

Route::get('/webhooks/whatsapp', [WhatsappController::class,'verify']); // GET verify token
Route::post('/webhooks/whatsapp', [WhatsappController::class,'receive']); // inbound
Route::post('/webhooks/whatsapp/send', [WhatsappController::class,'send']); // outbound relay to WA API
