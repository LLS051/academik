<?php

namespace App\Http\Requests\Admin;

use App\Models\Provider;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Creates or updates a provider, depending on whether the route has one.
 */
class SaveProviderRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['name', 'category', 'city', 'contactName', 'phone'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::squish($this->input($field)) ?: null]);
            }
        }

        $website = $this->input('website');

        if (is_string($website) && $website !== '' && ! str_contains($website, '://')) {
            $this->merge(['website' => 'https://'.trim($website)]);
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
            'name' => ['required', 'string', 'min:3', 'max:100', Rule::unique(Provider::class, 'name')->ignore($this->route('provider'))],
            'category' => ['required', 'string', 'max:40'],
            'city' => ['required', 'string', 'max:60'],
            'contactName' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s()+.-]{8,}$/'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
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
            'name.unique' => 'Ya existe un proveedor con ese nombre.',
            'phone.regex' => 'Escribe un teléfono válido, por ejemplo +505 8888 8888.',
            'website.url' => 'Escribe una dirección válida, por ejemplo www.proveedor.com.',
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
            'category' => 'categoría',
            'city' => 'ciudad',
            'contactName' => 'contacto',
            'email' => 'correo',
            'phone' => 'teléfono',
            'website' => 'sitio web',
            'description' => 'descripción',
        ];
    }

    /**
     * Columns, ready to be stored.
     *
     * @return array<string, mixed>
     */
    public function providerAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
            'category' => $this->validated('category'),
            'city' => $this->validated('city'),
            'contact_name' => $this->validated('contactName'),
            'email' => $this->validated('email'),
            'phone' => $this->validated('phone'),
            'website' => $this->validated('website'),
            'description' => $this->validated('description'),
        ];
    }
}
