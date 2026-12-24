<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublicationStatus;
use Illuminate\Validation\Rule;

/**
 * Only the fields that are sent change, so the status can be updated alone. A
 * new file replaces the current one.
 */
class UpdateDocumentRequest extends StoreDocumentRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return array_map(fn (array $rules): array => ['sometimes', ...$rules], [
            ...parent::rules(),
            'status' => ['required', Rule::enum(PublicationStatus::class)],
        ]);
    }
}
