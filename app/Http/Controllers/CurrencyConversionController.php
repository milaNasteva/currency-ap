<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConvertRequest;
use App\Repositories\ConversionRepositoryInterface;
use App\Services\IFixerService;
use Illuminate\Http\JsonResponse;

class CurrencyConversionController extends Controller
{
    protected IFixerService $fixer;
    protected ConversionRepositoryInterface $repo;

    public function __construct(IFixerService $fixer, ConversionRepositoryInterface $repo)
    {
        $this->fixer = $fixer;
        $this->repo = $repo;
    }

    public function convert(ConvertRequest $request): JsonResponse
    {
        $data = $request->validated();

        // call the provider
        $result = $this->fixer->convert(
            $data['source_currency'],
            $data['target_currency'],
            (float) $data['value']
        );

        // If API returned an error
        if (!isset($result['success']) || $result['success'] === false) {
            return response()->json([
                'success' => false,
                'error' => $result['error'] ?? 'Unknown error from Fixer service'
            ], 500);
        }
        
        // Persist conversion data
        $conversion = $this->repo->create($result['data']);

        // well formatted response
        $response = [
            'id' => $conversion->id,
            'timestamp' => $conversion->created_at->toDateTimeString(),
            'provider' => $conversion->provider,
            'source_currency' => $conversion->source_currency,
            'target_currency' => $conversion->target_currency,
            'value' => (float) $conversion->value,
            'converted_value' => (float) $conversion->converted_value,
            'exchange_rate' => (float) $conversion->exchange_rate,
            'meta' => $conversion->meta,
        ];

        return response()->json($response, 200);
    }
}
