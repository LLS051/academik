<?php

namespace App\Http\Requests\Admin;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Course;
use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'course' => ['required', 'string', Rule::exists(Course::class, 'slug')],
            'category' => ['required', Rule::in(Document::CATEGORIES)],
            'status' => ['required', Rule::enum(PublicationStatus::class)->only([PublicationStatus::Published, PublicationStatus::Draft])],
            'file' => ['required', File::types(DocumentType::EXTENSIONS)->extensions(DocumentType::EXTENSIONS)->max('50mb')],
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
            'course' => 'curso',
            'category' => 'categoría',
            'status' => 'estado',
            'file' => 'archivo',
        ];
    }
}
