<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Support\NationalId;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Creates or updates an account, depending on whether the route has a user.
 */
class SaveUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $account = $this->route('user');

        return ! $account instanceof User || $this->user()->can('update', $account);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? Str::squish($this->input('name')) : $this->input('name'),
            'email' => is_string($this->input('email')) ? Str::lower(trim($this->input('email'))) : $this->input('email'),
            'nationalId' => NationalId::normalize($this->input('nationalId')) ?: null,
            'phone' => PhoneNumber::normalize($this->input('phone')) ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $account = $this->route('user');

        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'nationalId' => [
                Rule::requiredIf($this->input('role') === UserRole::Student->value),
                'nullable',
                'string',
                'regex:'.NationalId::PATTERN,
                Rule::unique(User::class, 'national_id')->ignore($account),
            ],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($account)],
            'phone' => ['nullable', 'string', 'regex:/^\d{10,15}$/'],
            'role' => ['required', Rule::enum(UserRole::class)->only(UserPolicy::manageableRoles($this->user()))],
            'isActive' => ['required', 'boolean'],
            'courses' => ['present', 'array'],
            'courses.*' => ['string', Rule::exists(Course::class, 'slug')],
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
            'nationalId.required' => 'La cédula es obligatoria para los alumnos.',
            'nationalId.regex' => 'Escribe la cédula completa, por ejemplo 001-010190-0001A.',
            'nationalId.unique' => 'Ya existe una cuenta con esa cédula.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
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
            'role' => 'rol',
            'courses' => 'cursos',
        ];
    }
}
