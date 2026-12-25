<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAssistantChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_returns_a_useful_answer_when_openai_is_unavailable(): void
    {
        config([
            'openai.api_key' => 'test-key',
            'openai.base_uri' => 'https://api.openai.com/v1',
            'openai.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'https://api.openai.com/v1/chat/completions' => Http::response([
                'error' => ['message' => 'Rate limit exceeded'],
            ], 429),
        ]);

        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Quels sont vos tarifs ?',
            'context' => 'general',
        ]);

        $response
            ->assertOk()
            ->assertJson(['success' => true]);

        $answer = (string) $response->json('answer');

        $this->assertStringContainsString('77 531 65 96', $answer);
        $this->assertStringNotContainsString("Je n'ai pas pu traiter", $answer);

        $this->assertDatabaseHas('ai_conversations', [
            'context' => 'general',
            'user_message' => 'Quels sont vos tarifs ?',
            'ai_message' => $answer,
        ]);
    }
}
