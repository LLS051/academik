<?php

namespace App\Http\Requests\Student;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConsentsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sharesDataWithProviders' => ['required', 'boolean'],
            'allowsImageUse' => ['required', 'boolean'],
            'wantsPromotions' => ['required', 'boolean'],
        ];
    }

    /**
     * Optional authorizations, ready to be stored.
     *
     * @return array{shares_data_with_providers: bool, allows_image_use: bool, wants_promotions: bool}
     */
    public function consents(): array
    {
        return [
            'shares_data_with_providers' => $this->boolean('sharesDataWithProviders'),
            'allows_image_use' => $this->boolean('allowsImageUse'),
            'wants_promotions' => $this->boolean('wantsPromotions'),
        ];
    }
}
