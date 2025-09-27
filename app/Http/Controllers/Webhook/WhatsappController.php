<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\AiMessage;
use App\Models\Company;
use App\Services\AiClientService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    // GET /api/webhooks/whatsapp?hub.mode=subscribe&hub.verify_token=...&hub.challenge=...
    public function verify(Request $r)
    {
        if ($r->get('hub_verify_token') === env('WHATSAPP_VERIFY_TOKEN')) {
            return response($r->get('hub_challenge'), 200);
        }
        return response('Invalid verify token', 403);
    }

    // POST eventos entrantes (mensajes, estatus, etc.)
    public function receive(Request $r, AiClientService $ai)
    {
        // (Opcional) Firmas de Meta
        if ($secret = config('services.whatsapp.app_secret')) {
            $their = $r->header('X-Hub-Signature-256');
            $calc  = 'sha256=' . hash_hmac('sha256', $r->getContent(), $secret);
            if (!hash_equals($their ?? '', $calc)) {
                return response('Invalid signature', 403);
            }
        }

        $payload = $r->all();

        // Estructura típica Cloud API:
        // entry[0].changes[0].value.messages[*]
        $value    = data_get($payload, 'entry.0.changes.0.value', []);
        $messages = data_get($value, 'messages', []);
        $phoneId  = data_get($value, 'metadata.phone_number_id');

        // Si hay mensajes entrantes
        foreach ($messages as $msg) {
            $from = data_get($msg, 'from'); // E164 sin '+'
            $type = data_get($msg, 'type');
            $text = $type === 'text' ? data_get($msg, 'text.body') : '[mensaje no-texto]';

            // (Opcional) Resolver empresa por NIT que te envías en profile/metadata, aquí lo dejamos nulo
            $company = null;

            // Respuesta IA (OpenAI o Gemini)
            $answer = $ai->openai("Eres un asistente contable. Responde breve a: " . $text);

            AiMessage::create([
                'company_id' => $company?->id,
                'channel'    => 'whatsapp',
                'provider'   => 'openai',
                'prompt'     => $text,
                'response'   => $answer,
                'meta'       => ['incoming'=>$msg, 'phone_number_id'=>$phoneId],
            ]);

            // Responder por el mismo hilo
            app(WhatsappService::class)->sendText("+$from", $answer);
        }

        // Maneja también 'statuses' si quieres trazabilidad de entrega/lectura
        // $statuses = data_get($value, 'statuses', []);

        return response()->json(['ok' => true]);
    }

    // POST /api/webhooks/whatsapp/send  (para pruebas desde Postman)
    // body: { "to":"+57300XXXXXXX", "text":"Hola" }
    public function send(Request $r)
    {
        $data = $r->validate([
            'to'   => ['required','string'],
            'text' => ['nullable','string'],
            'template' => ['nullable','string'],
        ]);

        $wa = app(WhatsappService::class);
        $resp = isset($data['template'])
            ? $wa->sendTemplate($data['to'], $data['template'])
            : $wa->sendText($data['to'], $data['text'] ?? 'Hola 👋');

        return response()->json($resp);
    }
}
