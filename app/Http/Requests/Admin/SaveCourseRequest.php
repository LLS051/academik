<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublicationStatus;
use App\Models\Course;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * Creates or updates a course, depending on whether the route has one.
 */
class SaveCourseRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['name', 'certificateName', 'category', 'instructor'] as $field) {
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
            'name' => ['required', 'string', 'min:4', 'max:100', Rule::unique(Course::class, 'name')->ignore($this->route('course'))],
            'certificateName' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:600'],
            'category' => ['required', 'string', 'max:40'],
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'instructor' => ['required', 'string', 'max:100'],
            'durationHours' => ['required', 'integer', 'between:1,1000'],
            'cover' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max('5mb')],
            'removeCover' => ['boolean'],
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
            'name.unique' => 'Ya existe un curso con ese nombre.',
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
            'name' => 'nombre del curso',
            'certificateName' => 'nombre en el certificado',
            'description' => 'descripción',
            'category' => 'categoría',
            'status' => 'estado',
            'instructor' => 'docente',
            'durationHours' => 'duración',
            'cover' => 'foto',
        ];
    }

    /**
     * Course columns, ready to be stored.
     *
     * @return array<string, mixed>
     */
    public function courseAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
            'certificate_name' => $this->validated('certificateName'),
            'description' => $this->validated('description'),
            'category' => $this->validated('category'),
            'status' => $this->validated('status'),
            'instructor' => $this->validated('instructor'),
            'duration_hours' => $this->validated('durationHours'),
        ];
    }
}
