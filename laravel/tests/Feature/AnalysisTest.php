<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class AnalysisTest extends TestCase
{
    public function test_dashboard_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Laravel');
    }

    public function test_text_is_proxied_to_rust(): void
    {
        Http::fake(['*/analyze/text' => Http::response(['word_count' => 2, 'character_count' => 11, 'top_words' => []])]);
        $this->post('/analyze', ['text' => 'hello world'])
            ->assertRedirect('/')->assertSessionHas('text_result.word_count', 2);
        Http::assertSent(fn ($request) => $request->url() === config('services.rust.url').'/analyze/text');
    }

    public function test_invalid_dataset_is_rejected_before_reaching_rust(): void
    {
        Http::fake();
        $this->from('/')->post('/statistics', ['numbers' => 'hello,10'])
            ->assertRedirect('/')->assertSessionHasErrors('numbers');
        Http::assertNothingSent();
    }
}
