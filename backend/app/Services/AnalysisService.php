<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalysisService
{
    private string $apiToken;
    private string $model;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiToken = config('services.huggingface.token', '');
        $this->model    = config('services.huggingface.model', 'Qwen/Qwen2.5-7B-Instruct');
        $this->apiUrl   = 'https://router.huggingface.co/v1/chat/completions';
    }

    /**
     * Analyze review content and return structured result.
     *
     * @return array{sentiment: string, sentiment_score: float, score: int, topics: array<string>, analyzed_at: string}
     */
    public function analyze(string $content): array
    {
        $content = trim($content);
        if ($content === '') {
            return [
                'sentiment'       => 'neutral',
                'sentiment_score' => 0.0,
                'score'           => 50,
                'topics'          => [],
                'analyzed_at'     => now()->toIso8601String(),
            ];
        }

        if (! empty($this->apiToken)) {
            try {
                return $this->analyzeWithHuggingFace($content);
            } catch (\Throwable $e) {
                Log::warning('AnalysisService: Hugging Face failed, falling back to rule-based analysis', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->analyzeRuleBased($content);
    }

    /**
     * @return array{sentiment: string, sentiment_score: float, score: int, topics: array<string>, analyzed_at: string}
     */
    private function analyzeWithHuggingFace(string $content): array
    {
        $prompt = $this->buildPrompt($content);

        $response = Http::withToken($this->apiToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->acceptJson()
            ->timeout(15)
            ->post($this->apiUrl, [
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

        $raw = (string) $response->json('choices.0.message.content', '');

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
     * @return array{sentiment: string, sentiment_score: float, score: int, topics: array<string>, analyzed_at: string}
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

        $sentimentScore = isset($data['sentiment_score']) ? (float) $data['sentiment_score'] : 0.0;
        $sentimentScore = max(-1.0, min(1.0, $sentimentScore));

        $score = (int) round((($sentimentScore + 1) / 2) * 100);
        $score = max(0, min(100, $score));

        $topics = isset($data['topics']) && is_array($data['topics'])
            ? array_values(array_filter(array_map('strval', $data['topics'])))
            : [];

        return [
            'sentiment'       => $sentiment,
            'sentiment_score' => $sentimentScore,
            'score'           => $score,
            'topics'          => array_slice($topics, 0, 5),
            'analyzed_at'     => now()->toIso8601String(),
        ];
    }

    /**
     * @return array{sentiment: string, sentiment_score: float, score: int, topics: array<string>, analyzed_at: string}
     */
    private function analyzeRuleBased(string $content): array
    {
        $text = function_exists('mb_strtolower') ? mb_strtolower($content, 'UTF-8') : strtolower($content);

        $positive = [
            'excellent', 'great', 'amazing', 'perfect', 'love', 'loved', 'awesome', 'good', 'fast', 'quick',
            'bon', 'super', 'parfait', 'j\'adore', 'incroyable', 'top', 'rapide', 'recommande', 'satisfait',
        ];
        $negative = [
            'bad', 'terrible', 'awful', 'broken', 'damaged', 'late', 'slow', 'disappoint', 'worst', 'refund',
            'mauvais', 'horrible', 'nul', 'cassé', 'casse', 'abîmé', 'retard', 'lent', 'déçu', 'arnaque',
        ];

        $posHits = $this->countOccurrences($text, $positive);
        $negHits = $this->countOccurrences($text, $negative);

        if ($posHits === 0 && $negHits === 0) {
            $sentimentScore = 0.0;
        } else {
            $sentimentScore = ($posHits - $negHits) / ($posHits + $negHits);
        }
        $sentimentScore = max(-1.0, min(1.0, (float) $sentimentScore));

        $sentiment = 'neutral';
        if ($sentimentScore >= 0.2) {
            $sentiment = 'positive';
        } elseif ($sentimentScore <= -0.2) {
            $sentiment = 'negative';
        }

        $topicsMap = [
            'delivery'     => ['delivery', 'shipping', 'arrive', 'arrival', 'package', 'livraison', 'expedition', 'colis', 'retard'],
            'price'        => ['price', 'cost', 'cheap', 'expensive', 'deal', 'discount', 'prix', 'cher', 'coût', 'promo'],
            'quality'      => ['quality', 'build', 'durable', 'fragile', 'defect', 'qualité', 'solide', 'fini', 'défaut'],
            'support'      => ['support', 'help', 'service', 'customer service', 'sav', 'service client', 'assistance'],
            'performance'  => ['performance', 'speed', 'slow', 'bug', 'crash', 'lag', 'rapide', 'lent', 'plant', 'plante'],
            'design'       => ['design', 'look', 'color', 'style', 'couleur', 'beau', 'moche', 'esthétique'],
        ];

        $topicHits = [];
        foreach ($topicsMap as $topic => $keywords) {
            $hits = $this->countOccurrences($text, $keywords);
            if ($hits > 0) {
                $topicHits[$topic] = $hits;
            }
        }
        arsort($topicHits);
        $topics = array_slice(array_keys($topicHits), 0, 5);

        $score = (int) round((($sentimentScore + 1) / 2) * 100);
        $score = max(0, min(100, $score));

        return [
            'sentiment'       => $sentiment,
            'sentiment_score' => $sentimentScore,
            'score'           => $score,
            'topics'          => $topics,
            'analyzed_at'     => now()->toIso8601String(),
        ];
    }

    /**
     * @param array<int, string> $keywords
     */
    private function countOccurrences(string $text, array $keywords): int
    {
        $hits = 0;
        foreach ($keywords as $kw) {
            $kw = trim($kw);
            if ($kw === '') {
                continue;
            }
            $hits += substr_count($text, $kw);
        }
        return $hits;
    }
}
