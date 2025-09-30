<?php
namespace App\Services;

interface IFixerService
{
    /**
     * Get rates for given symbols, returns associative rates array
     *
     * @param string[] $symbols
     * @return array keyed by currency code => rate
     */
    public function getLatestRates(array $symbols = []): array;

    /**
     * Convert amount from source to target (uses latest)
     * returns array with keys: exchange_rate, converted_value, meta...
     */
    public function convert(string $source, string $target, float $amount): array;
}
