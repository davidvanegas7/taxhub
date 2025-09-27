<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiClientService {
  public function openai(string $prompt, array $opts=[]): string {
    $resp = Http::withToken(config('services.openai.key'))
      ->post('https://api.openai.com/v1/chat/completions', [
        'model' => config('services.openai.model','gpt-4.1-mini'),
        'messages' => [
          ['role'=>'system','content'=>$opts['system'] ?? 'You are a helpful assistant.'],
          ['role'=>'user','content'=>$prompt],
        ],
        'temperature' => $opts['temperature'] ?? 0.2,
      ])->throw()->json();
    return $resp['choices'][0]['message']['content'] ?? '';
  }

  public function gemini(string $prompt, array $opts=[]): string {
    $model = config('services.gemini.model','gemini-1.5-flash');
    $key   = config('services.gemini.key');

    $resp = Http::withHeaders(['x-goog-api-key'=>$key])
      ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
        'contents' => [['parts' => [['text'=>$prompt]]]],
        'generationConfig' => ['temperature'=>$opts['temperature'] ?? 0.2],
      ])->throw()->json();

    return $resp['candidates'][0]['content']['parts'][0]['text'] ?? '';
  }
}
