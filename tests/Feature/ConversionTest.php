<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\FixerService;
use Illuminate\Support\Facades\Artisan;

class ConversionTest extends TestCase
{
    
public function test_conversion_endpoint()
{
    $this->mock(FixerService::class, function ($mock) {
        $mock->shouldReceive('convert')
            ->once()
            ->andReturn([
                'success' => true,
                'data' => [
                    'source_currency' => 'USD',
                    'target_currency' => 'EUR',
                    'value' => 100,
                    'converted_value' => 85,
                    'exchange_rate' => 0.85,
                    'provider' => 'fixer',
                    'meta' => ['raw_rates' => ['USD' => 1, 'EUR' => 0.85]],
                ],
            ]);
    });

    $payload = [
        'source_currency' => 'USD',
        'target_currency' => 'EUR',
        'value' => 100
    ];

    $response = $this->postJson('/api/admin/convert', $payload);

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'id',
                 'timestamp',
                 'provider',
                 'source_currency',
                 'target_currency',
                 'value',
                 'converted_value',
                 'exchange_rate',
                 'meta',
             ]);
}

}
