<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class StudyMaterialGenerator
{
    public function generate(string $sourceText, string $explanationLevel = 'normal'): array
    {
        $model = config('services.openrouter.model');
        $apiKey = config('services.openrouter.key');
        $baseUrl = config('services.openrouter.base_url');

        if (!$apiKey) {
            throw new RuntimeException('OPENAI_API_KEY is missing.');
        }

        $prompt = <<<PROMPT
You are an academic AI study coach.

The user will provide study material and an explanation style: simple, normal, or detailed.

Your task is to return ONLY valid JSON with this exact structure:

{
  "summary": "string",
  "key_concepts": [
    {
      "title": "string",
      "description": "string"
    }
  ],
  "practice_questions": [
    "string"
  ],
  "multiple_choice_questions": [
    {
      "question": "string",
      "options": ["string", "string", "string", "string"],
      "correct_answer": "string"
    }
  ],
  "study_plan": [
    "string"
  ]
}

Rules:
- Do not invent information not present in the source text.
- Keep the language aligned with the selected explanation style.
- Create 3 key concepts.
- Create 3 practice questions.
- Create 3 multiple-choice questions.
- Each multiple-choice question must have exactly 4 options.
- The correct_answer must exactly match one of the 4 options.
- Create 3 short study plan steps.
- Return ONLY raw JSON and nothing else.

Explanation level: {$explanationLevel}

Study material:
{$sourceText}
PROMPT;

        $response = Http::withToken($apiKey)
            ->baseUrl($baseUrl)
            ->timeout(30)
            ->retry(2, 500)
            ->acceptJson()
            ->post('/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ])
            ->throw()
            ->json();

        $text = data_get($response, 'choices.0.message.content');

        if (!$text) {
            throw new RuntimeException('No text returned from OpenAI.');
        }

        $decoded = json_decode($text, true);

        if (!is_array($decoded)) {
            throw new RuntimeException('OpenAI did not return valid JSON.');
        }

        return [
            'summary' => $decoded['summary'] ?? null,
            'key_concepts' => $decoded['key_concepts'] ?? [],
            'practice_questions' => $decoded['practice_questions'] ?? [],
            'multiple_choice_questions' => $decoded['multiple_choice_questions'] ?? [],
            'study_plan' => $decoded['study_plan'] ?? [],
        ];
    }
}
