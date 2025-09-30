<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ConvertRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'source_currency' => 'required|string|size:3',
            'target_currency' => 'required|string|size:3|different:source_currency',
            'value' => 'required|numeric|min:0.01',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'source_currency' => strtoupper($this->input('source_currency')),
            'target_currency' => strtoupper($this->input('target_currency')),
        ]);
    }

    public function messages()
    {
        return [
            'source_currency.required' => 'Please provide the source currency code.',
            'source_currency.size' => 'Source currency must be a 3-letter code (e.g., USD).',
            'target_currency.required' => 'Please provide the target currency code.',
            'target_currency.size' => 'Target currency must be a 3-letter code (e.g., EUR).',
            'target_currency.different' => 'Target currency must be different from the source currency.',
            'value.required' => 'Please enter an amount to convert.',
            'value.numeric' => 'The amount must be a number.',
            'value.min' => 'The amount must be at least 0.01.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors'  => $validator->errors()
        ], 422));
    }
}
