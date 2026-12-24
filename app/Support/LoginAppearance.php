<?php

namespace App\Support;

use App\Enums\LoginFont;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Editable cover (image and texts) and help contact of the login screen.
 */
class LoginAppearance
{
    private const KEY = 'login_appearance';

    private const DEFAULT_IMAGE_URL = '/images/brand/portada-colibri-academy.webp';

    private const DEFAULTS = [
        'headline' => 'Aprendé a crear.',
        'highlight' => 'Creá para vender.',
        'description' => 'Cursos, recursos y herramientas para tu negocio.',
        'font' => LoginFont::PlayfairDisplay->value,
        'descriptionFont' => LoginFont::Manrope->value,
        'headlineColor' => '#FFFFFF',
        'highlightColor' => '#E8CFA9',
        'helpWhatsapp' => null,
    ];

    /**
     * @return array{headline: string, highlight: string|null, description: string|null, font: string, descriptionFont: string, headlineColor: string, highlightColor: string, helpWhatsapp: string|null, imageUrl: string, hasCustomImage: bool}
     */
    public function current(): array
    {
        $stored = $this->stored();
        $texts = [...self::DEFAULTS, ...$stored];
        $imagePath = $stored['imagePath'] ?? null;

        return [
            'headline' => $texts['headline'],
            'highlight' => $texts['highlight'],
            'description' => $texts['description'],
            'font' => $texts['font'],
            'descriptionFont' => $texts['descriptionFont'],
            'headlineColor' => $texts['headlineColor'],
            'highlightColor' => $texts['highlightColor'],
            'helpWhatsapp' => $texts['helpWhatsapp'],
            'imageUrl' => $imagePath === null ? self::DEFAULT_IMAGE_URL : '/storage/'.$imagePath,
            'hasCustomImage' => $imagePath !== null,
        ];
    }

    /**
     * Save the texts and, when given, replace or restore the cover image.
     *
     * @param  array<string, string|null>  $texts
     */
    public function update(array $texts, ?UploadedFile $image, bool $restoreImage): void
    {
        $previousPath = $this->stored()['imagePath'] ?? null;

        $imagePath = match (true) {
            $image !== null => $image->store('login', ['disk' => 'public']),
            $restoreImage => null,
            default => $previousPath,
        };

        Setting::query()->updateOrCreate(['key' => self::KEY], [
            'value' => [
                ...Arr::only($texts, array_keys(self::DEFAULTS)),
                'imagePath' => $imagePath ?: null,
            ],
        ]);

        if ($previousPath !== null && $previousPath !== $imagePath) {
            Storage::disk('public')->delete($previousPath);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function stored(): array
    {
        return Setting::query()->firstWhere('key', self::KEY)->value ?? [];
    }
}
