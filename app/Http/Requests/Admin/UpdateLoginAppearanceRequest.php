<?php

namespace App\Http\Requests\Admin;

use App\Enums\LoginFont;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateLoginAppearanceRequest extends FormRequest
{
    /**
     * Reduce the WhatsApp number to international digits.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['helpWhatsapp' => PhoneNumber::normalize($this->input('helpWhatsapp'))]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'headline' => ['required', 'string', 'max:60'],
            'highlight' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:140'],
            'font' => ['required', Rule::enum(LoginFont::class)],
            'descriptionFont' => ['required', Rule::enum(LoginFont::class)],
            'headlineColor' => ['required', 'hex_color'],
            'highlightColor' => ['required', 'hex_color'],
            'helpWhatsapp' => ['nullable', 'string', 'regex:/^\d{10,15}$/'],
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max('5mb')],
            'restoreImage' => ['boolean'],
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
            'helpWhatsapp.regex' => 'Escribe un número de WhatsApp válido, por ejemplo +505 8888 8888.',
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
            'headline' => 'primera línea',
            'highlight' => 'segunda línea',
            'description' => 'descripción',
            'font' => 'tipo de letra del título',
            'descriptionFont' => 'tipo de letra de la descripción',
            'headlineColor' => 'color de la primera línea',
            'highlightColor' => 'color de la segunda línea',
            'image' => 'imagen',
        ];
    }
}
