<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class RustProcessor
{
    public function process(string $endpoint, array $payload): array
    {
        try {
            $response = Http::baseUrl(config('services.rust.url'))
                ->acceptJson()->timeout(5)->post($endpoint, $payload);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Rust processing service is temporarily unavailable.', previous: $exception);
        }

        if (! $response->successful() || ! is_array($response->json())) {
            throw new RuntimeException('The processing service could not complete your request.');
        }

        return $response->json();
    }
}
