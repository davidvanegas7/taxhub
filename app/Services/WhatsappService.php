<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsappService
{
    protected string $base;
    protected string $token;
    protected string $phoneId;

    public function __construct()
    {
        $this->token   = config('services.whatsapp.token');
        $this->phoneId = config('services.whatsapp.phone_number_id');
        $this->base    = "https://graph.facebook.com/v20.0/{$this->phoneId}";
    }

    public function sendText(string $toE164, string $body): array
    {
        return Http::withToken($this->token)->post("{$this->base}/messages", [
            'messaging_product' => 'whatsapp',
            'to'   => $toE164,     // +57300XXXXXXX
            'type' => 'text',
            'text' => ['body' => $body],
        ])->throw()->json();
    }

    public function sendTemplate(string $toE164, string $name, string $lang='es')
    {
        return Http::withToken($this->token)->post("{$this->base}/messages", [
            'messaging_product' => 'whatsapp',
            'to'   => $toE164,
            'type' => 'template',
            'template' => [
                'name' => $name,                // p.ej. "hello_world" o tu plantilla aprobada
                'language' => ['code' => $lang] // "es", "es_AR", etc.
            ]
        ])->throw()->json();
    }
}
