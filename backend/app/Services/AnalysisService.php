<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalysisService
{
    private string $apiKey;
    private string $model;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey  = config('services.anthropic.key', '');
        $this->model   = config('services.anthropic.model', 'claude-haiku-4-5-20251001');
        $this->apiUrl  = 'https://api.anthropic.com/v1/messages';

        if (empty($this->apiKey)) {
            throw new \RuntimeException('ANTHROPIC_API_KEY is not configured');
        }
    }

    /**
     * Analyze review content and return structured result.
     *
     * @return array{sentiment: string, sentiment_score: float, topics: array<string>, analyzed_at: string}
     */
    public function analyze(string $content): array
    {
        $prompt = $this->buildPrompt($content);

        $response = Http::withHeaders([
            'x-api-key'         => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->timeout(15)->post($this->apiUrl, [
            'model'      => $this->model,
            'max_tokens' => 512,
            'messages'   => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            Log::error('AnalysisService API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new \RuntimeException('AI analysis failed: ' . $response->status());
        }

        $raw = $response->json('content.0.text', '');

        return $this->parseResult($raw);
    }

    private function buildPrompt(string $content): string
    {
        return <<<PROMPT
Analyze the following customer review. Return ONLY a valid JSON object with these exact keys:
- "sentiment": one of "positive", "neutral", or "negative"
- "sentiment_score": float between -1.0 (very negative) and 1.0 (very positive)
- "topics": array of up to 5 short topic strings extracted from the review

Review:
{$content}

Respond with JSON only, no explanation.
PROMPT;
    }

    /**
     * Parse the raw AI text into a structured array.
     *
     * @return array{sentiment: string, sentiment_score: float, topics: array<string>, analyzed_at: string}
     */
    private function parseResult(string $raw): array
    {
        // Strip markdown code fences if present
        $cleaned = preg_replace('/```(?:json)?\s*|\s*```/', '', trim($raw));

        $data = json_decode($cleaned, true);

        if (!is_array($data)) {
            Log::warning('AnalysisService: unparseable AI response', ['raw' => $raw]);
            throw new \RuntimeException('AI returned unparseable response');
        }

        $sentiment = in_array($data['sentiment'] ?? '', ['positive', 'neutral', 'negative'], true)
            ? $data['sentiment']
            : 'neutral';

        $score = isset($data['sentiment_score']) ? (float) $data['sentiment_score'] : 0.0;
        $score = max(-1.0, min(1.0, $score));

        $topics = isset($data['topics']) && is_array($data['topics'])
            ? array_values(array_filter(array_map('strval', $data['topics'])))
            : [];

        return [
            'sentiment'       => $sentiment,
            'sentiment_score' => $score,
            'topics'          => array_slice($topics, 0, 5),
            'analyzed_at'     => now()->toIso8601String(),
        ];
    }
}
