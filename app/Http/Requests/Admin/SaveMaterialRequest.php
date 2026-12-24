<?php

namespace App\Http\Requests\Admin;

use App\Enums\MaterialAvailability;
use App\Models\Provider;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Creates or updates a material of the catalog.
 */
class SaveMaterialRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['name', 'category', 'unit'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::squish($this->input($field)) ?: null]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'provider' => ['required', 'string', Rule::exists(Provider::class, 'slug')],
            'category' => ['required', 'string', 'max:40'],
            'unit' => ['required', 'string', 'max:30'],
            'referencePrice' => ['required', 'numeric', 'decimal:0,2', 'between:0.01,9999999'],
            'availability' => ['required', Rule::enum(MaterialAvailability::class)],
            'description' => ['nullable', 'string', 'max:400'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'provider.required' => 'Elige el proveedor.',
            'referencePrice.between' => 'El precio debe ser mayor que cero.',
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
            'name' => 'nombre',
            'provider' => 'proveedor',
            'category' => 'categoría',
            'unit' => 'unidad',
            'referencePrice' => 'precio',
            'availability' => 'disponibilidad',
            'description' => 'descripción',
        ];
    }

    /**
     * Columns, ready to be stored.
     *
     * @return array<string, mixed>
     */
    public function materialAttributes(): array
    {
        return [
            'provider_id' => Provider::query()->where('slug', $this->validated('provider'))->value('id'),
            'name' => $this->validated('name'),
            'category' => $this->validated('category'),
            'unit' => $this->validated('unit'),
            'reference_price' => $this->validated('referencePrice'),
            'availability' => $this->validated('availability'),
            'description' => $this->validated('description'),
        ];
    }
}
