<?php

namespace App\Models;

use App\Enums\MaterialAvailability;
use Database\Factories\MaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Material of the catalog. Reference prices are in córdobas (NIO).
 *
 * @property int $id
 * @property int $provider_id
 * @property string $name
 * @property string|null $description
 * @property string $category
 * @property string $unit
 * @property string $reference_price
 * @property MaterialAvailability $availability
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['provider_id', 'name', 'description', 'category', 'unit', 'reference_price', 'availability'])]
class Material extends Model
{
    /** @use HasFactory<MaterialFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Provider, $this>
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reference_price' => 'decimal:2',
            'availability' => MaterialAvailability::class,
        ];
    }
}
