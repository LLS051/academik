<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Acceptance of one version of the terms, with the optional authorizations
 * the student gave.
 *
 * @property int $id
 * @property int $user_id
 * @property string $version
 * @property bool $shares_data_with_providers
 * @property bool $allows_image_use
 * @property bool $wants_promotions
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['version', 'shares_data_with_providers', 'allows_image_use', 'wants_promotions'])]
class TermsAcceptance extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shares_data_with_providers' => 'boolean',
            'allows_image_use' => 'boolean',
            'wants_promotions' => 'boolean',
        ];
    }
}
