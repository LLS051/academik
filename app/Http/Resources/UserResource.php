<?php

namespace App\Http\Resources;

use App\Models\Certificate;
use App\Models\User;
use App\Support\NationalId;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array. Personal data is only included for
     * accounts the signed-in user can manage.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $canManage = $request->user()->can('update', $this->resource);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'nationalId' => $canManage ? NationalId::format($this->national_id) : null,
            'phone' => $canManage ? $this->phone : null,
            'role' => $this->role->value,
            'status' => $this->deactivated_at === null ? 'active' : 'inactive',
            'registeredAt' => $this->created_at?->setTimezone(Certificate::TIME_ZONE)->toDateString(),
            'courses' => $this->courses->pluck('slug'),
            'canManage' => $canManage,
            'isSelf' => $request->user()->is($this->resource),
        ];
    }
}
