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
            'q' => 'granny flat vs adu difference aging',
            'a' => 'Granny flats are ADUs designed for aging-in-place — accessibility, quiet systems, and caregiver handoffs. Kinstead specializes in that use case.',
        ],
        [
            'q' => 'cost price estimate portland',
            'a' => 'Budgets depend on size and accessibility scope. We provide written ranges after a family consult and lot review.',
        ],
        [
            'q' => 'accessible bathroom zero step',
            'a' => 'Yes — curbless showers, grab-ready blocking, and zero-step entries are core Kinstead packages.',
        ],
        [
            'q' => 'permit portland multnomah family',
            'a' => 'We prepare plan sets for local accessory dwelling rules and manage comment cycles.',
        ],
        [
            'q' => 'noise privacy between houses',
            'a' => 'Insulation and HVAC placement are designed for two households sharing a lot.',
        ],
        [
            'q' => 'timeline how long build',
            'a' => 'Permit plus build typically spans several months. The ERP tracks inspections and material lead times.',
        ],
        [
            'q' => 'beaverton gresham service area',
            'a' => 'Kinstead serves Portland, Beaverton, Gresham, and nearby Multnomah County communities.',
        ],
        [
            'q' => 'siblings caregiving budget',
            'a' => 'Family consults capture roles and budget so drawings match how the household will actually use the flat.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a fire damage restoration company about: {$prompt}",
            'description' => "Write a compelling service description for fire and smoke restoration: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a fire damage restoration SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this fire restoration operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Kinstead Granny Flats. We design accessible backyard dwellings for Portland multigenerational families. Ask about layouts, accessibility, or booking a consult — or call (503) 555-0191.';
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
                        'content' => 'You are the Kinstead Granny Flats assistant for a Portland, OR granny flat specialist. Be concise about accessibility, permits, and family living. Never invent illegal claims.',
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
                            ['text' => "You are the Kinstead Granny Flats assistant for a Portland, OR granny flat specialist. Be concise about accessibility, permits, and family living. Never invent illegal claims.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
