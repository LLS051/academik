<?php

namespace App\Enums;

enum DocumentType: string
{
    case Pdf = 'pdf';
    case Word = 'docx';
    case Excel = 'xlsx';
    case PowerPoint = 'pptx';
    case Video = 'video';
    case Image = 'image';

    /**
     * File extensions accepted when uploading a document.
     */
    public const EXTENSIONS = ['pdf', 'docx', 'xlsx', 'pptx', 'png', 'jpg', 'jpeg', 'webp', 'mp4'];

    public static function fromExtension(string $extension): self
    {
        return match (strtolower($extension)) {
            'docx' => self::Word,
            'xlsx' => self::Excel,
            'pptx' => self::PowerPoint,
            'mp4' => self::Video,
            'png', 'jpg', 'jpeg', 'webp' => self::Image,
            default => self::Pdf,
        };
    }

    /**
     * Whether browsers can show the file without downloading it.
     */
    public function opensInBrowser(): bool
    {
        return in_array($this, [self::Pdf, self::Video, self::Image], true);
    }
}
