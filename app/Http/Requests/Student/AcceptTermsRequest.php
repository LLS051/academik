<?php

namespace App\Http\Requests\Student;

use App\Support\Terms;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class AcceptTermsRequest extends UpdateConsentsRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'version' => ['required', Rule::in([Terms::VERSION])],
            'acceptsTerms' => ['accepted'],
            'acceptsPrivacy' => ['accepted'],
            'acceptsReservations' => ['accepted'],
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
            'accepted' => 'Tenés que aceptar esta casilla para continuar.',
            'version.in' => 'Los términos se actualizaron. Recargá la página para leer la versión vigente.',
        ];
    }
}
