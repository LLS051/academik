<?php

namespace App\Http\Requests\Admin;

use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class StoreCertificateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course' => ['required', 'string'],
            'student' => ['required', 'integer'],
        ];
    }

    public function course(): Course
    {
        return Course::query()->where('slug', $this->validated('course'))->first() ?? $this->failEnrollment();
    }

    /**
     * Student who will receive the certificate. They must be enrolled.
     */
    public function student(): User
    {
        return $this->course()->students()->whereKey($this->integer('student'))->first() ?? $this->failEnrollment();
    }

    private function failEnrollment(): never
    {
        throw ValidationException::withMessages(['student' => 'El alumno no está inscrito en ese curso.']);
    }
}
