<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'palace stay specialist newport court wing lodging',
            'a' => 'Courtspan runs intake briefs, court-match desks, palace itinerary stacks, wing lodging logistics, butler packet routing, and stay-week support for Newport travelers.',
        ],
        [
            'q' => 'intake brief palaces court wing',
            'a' => 'Courtspan stores court windows and the first wing hold with the brief.',
        ],
        [
            'q' => 'court match desk consult court notes',
            'a' => 'Match jobs publish consult times and court notes.',
        ],
        [
            'q' => 'palace itinerary salon schedule backup',
            'a' => 'Palace jobs store salon notes and schedule backups.',
        ],
        [
            'q' => 'newport middletown jamestown bellevue service area',
            'a' => 'We serve Newport, Rhode Island, and U.S. palace stay specialist corridors.',
        ],
        [
            'q' => 'cost price palace stay estimate',
            'a' => 'Fees depend on nights and court depth. Courtspan quotes after the intake.',
        ],
        [
            'q' => 'whatsapp palace match status',
            'a' => 'Message Courtspan on WhatsApp or call (401) 555-4822 for stay status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a palace stay specialist about: {$prompt}",
            'description' => "Write a compelling service description for a palace stay specialist: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a palace stay specialist ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this palace stay specialist operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Courtspan Palace Match. We match Newport palace stays and courts. Ask about planning - or call (401) 555-4822.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Courtspan Palace Match assistant for a Newport, RI palace stay specialist. Be concise about intakes, courts, and wings. Never invent palace amenity guarantees, medical advice, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Courtspan Palace Match assistant for a Newport, RI palace stay specialist. Be concise about intakes, courts, and wings. Never invent palace amenity guarantees, medical advice, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
