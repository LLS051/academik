<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCalculatorSettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'defaultCurrency' => ['required', Rule::in(['NIO', 'USD'])],
            'exchangeRate' => ['required', 'numeric', 'decimal:0,4', 'between:1,1000'],
            'defaultMarginPercentage' => ['required', 'integer', 'between:0,95'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'defaultCurrency' => 'moneda',
            'exchangeRate' => 'tipo de cambio',
            'defaultMarginPercentage' => 'margen',
        ];
    }
}
