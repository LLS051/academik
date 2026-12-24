<?php

namespace App\Http\Requests\Settings;

use App\Concerns\ProfileValidationRules;
use App\Enums\UserRole;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * Prepare the data for validation. The academy manages the data of the
     * students: their name, for example, is printed on their certificates.
     */
    protected function prepareForValidation(): void
    {
        if (config('fortify.lowercase_usernames') && is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }

        if ($this->has('phone')) {
            $this->merge(['phone' => PhoneNumber::normalize($this->input('phone')) ?: null]);
        }

        if ($this->user()->role === UserRole::Student) {
            $this->merge($this->user()->only(['name', 'email', 'phone', 'job_title']));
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
            ...$this->profileRules($this->user()->id),
            'phone' => ['sometimes', 'nullable', 'string', 'regex:/^\d{10,15}$/'],
            'job_title' => ['sometimes', 'nullable', 'string', 'max:80'],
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
            'phone.regex' => 'Escribe un teléfono válido, por ejemplo 8888 8888.',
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
            'email' => 'correo',
            'job_title' => 'cargo',
        ];
    }
}
