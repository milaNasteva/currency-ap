<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Exception;

class FixerService implements IFixerService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.fixer.base_url', 'https://data.fixer.io/api/');
        $this->apiKey = config('services.fixer.key');
    }

    public function getLatestRates(array $symbols = []): array
    {
        try {
            // Generate a cache key based on requested symbols
            $cacheKey = 'fixer_rates_' . implode('_', $symbols);

            // Try to get rates from cache, or fetch and store them for 30 minutes
            return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($symbols) {
                $response = Http::timeout(15)->get($this->baseUrl . 'latest', [
                    'access_key' => $this->apiKey,
                    'symbols' => count($symbols) ? implode(',', $symbols) : null,
                ]);

                if (!$response->successful()) {
                    return [
                        'success' => false,
                        'error' => 'HTTP request failed: ' . $response->status(),
                    ];
                }

                $json = $response->json();

                if (isset($json['success']) && $json['success'] === false) {
                    return [
                        'success' => false,
                        'error' => $json['error']['info'] ?? json_encode($json),
                    ];
                }

                if (!isset($json['rates'])) {
                    return [
                        'success' => false,
                        'error' => 'Unexpected Fixer response: no rates found.',
                    ];
                }

                return [
                    'success' => true,
                    'rates' => $json['rates'],
                ];
            });
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage(),
            ];
        }
    }

    public function convert(string $source, string $target, float $amount): array
    {
        $ratesResponse = $this->getLatestRates([$source, $target]);

        if (!$ratesResponse['success']) {
            return [
                'success' => false,
                'error' => $ratesResponse['error'],
            ];
        }

        $rates = $ratesResponse['rates'];

        if (!isset($rates[$source]) || !isset($rates[$target])) {
            return [
                'success' => false,
                'error' => "One or more currency codes not returned by Fixer.",
            ];
        }

        $exchangeRate = $rates[$target] / $rates[$source];
        $convertedValue = $amount * $exchangeRate;

        return [
            'success' => true,
            'data' => [
                'source_currency' => $source,
                'target_currency' => $target,
                'value' => $amount,
                'converted_value' => round($convertedValue, 6),
                'exchange_rate' => round($exchangeRate, 12),
                'provider' => 'fixer',
                'meta' => [
                    'raw_rates' => $rates,
                ],
            ],
        ];
    }
}
