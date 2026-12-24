<?php

namespace App\Support;

use DateTimeInterface;
use GdImage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Draws certificates over the blank templates of resources/certificates. They
 * carry the academy's signature and stamp, so they must never be public.
 *
 * Templates are landscape sheets exported at 300 DPI, 2480 pixels high, without
 * the student, the course, or the date. Positions are measured on a canvas 1653
 * by 1240 pixels; wider sheets keep the same layout, centered.
 */
class CertificateRenderer
{
    private const CANVAS_WIDTH = 1653;

    private const CANVAS_HEIGHT = 1240;

    private const PDF_IMAGE_HEIGHT = 2480;

    private const PDF_POINTS_PER_PIXEL = 0.24;

    /**
     * Where the colored background starts, and text needs a white outline.
     */
    private const OUTLINE_START = 1150;

    private const INK = 0x001B32;

    private const BLACK = 0x000000;

    private const ACCENT = 0x117EA3;

    private const CITY = 'MANAGUA';

    private const MONTHS = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];

    /**
     * Render the certificate as a JPEG image.
     */
    public function image(string $courseSlug, string $studentName, string $courseName, DateTimeInterface $issuedAt, bool $isSample = false, int $height = self::CANVAS_HEIGHT): string
    {
        $canvas = $this->loadTemplate($courseSlug, $height);

        $this->drawCentered($canvas, Str::upper($studentName), 829, 632, 53, 1060, self::BLACK);
        $this->drawCentered($canvas, 'POR HABER CURSADO Y APROBADO SUS ESTUDIOS DE', 850, 784, 31, 860, self::INK);
        $this->drawCentered($canvas, '“'.Str::upper($courseName).'”', 850, 824, 33, 860, self::ACCENT);
        $this->drawDate($canvas, $issuedAt);

        if ($isSample) {
            $this->drawSampleMark($canvas);
        }

        ob_start();
        imagejpeg($canvas, null, 92);

        return (string) ob_get_clean();
    }

    /**
     * Render the certificate as a one-page PDF ready to print.
     */
    public function pdf(string $courseSlug, string $studentName, string $courseName, DateTimeInterface $issuedAt, bool $isSample = false): string
    {
        $jpeg = $this->image($courseSlug, $studentName, $courseName, $issuedAt, $isSample, self::PDF_IMAGE_HEIGHT);
        [$width, $height] = getimagesizefromstring($jpeg) ?: throw new RuntimeException('The certificate image could not be read.');
        $pageWidth = $width * self::PDF_POINTS_PER_PIXEL;
        $pageHeight = $height * self::PDF_POINTS_PER_PIXEL;
        $content = sprintf('q %.2F 0 0 %.2F 0 0 cm /Im0 Do Q', $pageWidth, $pageHeight);

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>', $pageWidth, $pageHeight),
            sprintf("<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream", $width, $height, strlen($jpeg), $jpeg),
            sprintf("<< /Length %d >>\nstream\n%s\nendstream", strlen($content), $content),
        ];

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $table = "0000000000 65535 f \n";

        foreach ($objects as $index => $object) {
            $table .= sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $size = count($objects) + 1;

        return $pdf."xref\n0 {$size}\n{$table}trailer\n<< /Size {$size} /Root 1 0 R >>\nstartxref\n".strlen($pdf)."\n%%EOF\n";
    }

    /**
     * Load the template of the course, or the general one if it has none.
     */
    private function loadTemplate(string $courseSlug, int $height): GdImage
    {
        $path = resource_path("certificates/{$courseSlug}.png");
        $template = imagecreatefrompng(is_file($path) ? $path : resource_path('certificates/base.png'));

        if ($template === false) {
            throw new RuntimeException("The certificate template of [{$courseSlug}] could not be read.");
        }

        $width = (int) round(imagesx($template) * $height / imagesy($template));
        $canvas = imagecreatetruecolor(max(1, $width), max(1, $height));
        imagefill($canvas, 0, 0, 0xFFFFFF);
        imagecopyresampled($canvas, $template, 0, 0, 0, 0, $width, $height, imagesx($template), imagesy($template));

        return $canvas;
    }

    /**
     * Draw a line of text centered on a point, reduced if it does not fit. It has
     * a white outline where it crosses the colored background.
     */
    private function drawCentered(GdImage $canvas, string $text, float $center, float $baseline, float $size, float $maxWidth, int $color): void
    {
        $size = min($size, $size * $maxWidth / $this->textWidth($text, $size));

        $x = $center - $this->textWidth($text, $size) / 2;

        $this->clipToOutline($canvas, true);

        foreach ($this->outlineOffsets() as [$dx, $dy]) {
            $this->drawText($canvas, $text, $x + $dx, $baseline + $dy, $size, 0xFFFFFF);
        }

        $this->clipToOutline($canvas, false);
        $this->drawText($canvas, $text, $x, $baseline, $size, $color);
    }

    /**
     * Draw "Dado en: Managua a los 20 días del mes de diciembre del año 2026",
     * underlining the values. It has a white outline where it crosses the
     * colored background.
     */
    private function drawDate(GdImage $canvas, DateTimeInterface $issuedAt): void
    {
        $date = Carbon::instance($issuedAt);
        $size = 32.0;
        $gap = 9.0;
        $words = [
            ['DADO EN:', false],
            [self::CITY, true],
            [$date->day === 1 ? 'AL' : 'A LOS', false],
            [(string) $date->day, true],
            [$date->day === 1 ? 'DÍA DEL MES DE' : 'DÍAS DEL MES DE', false],
            [self::MONTHS[$date->month - 1], true],
            ['DEL AÑO', false],
            [(string) $date->year, true],
        ];

        $widths = array_map(fn (array $word): float => $this->textWidth($word[0], $size), $words);
        $start = 848 - (array_sum($widths) + $gap * (count($words) - 1)) / 2;
        $scale = $this->scale($canvas);
        $margin = $this->margin($canvas);

        foreach ([true, false] as $isOutline) {
            $x = $start;
            $this->clipToOutline($canvas, $isOutline);

            foreach ($words as $index => [$text, $isValue]) {
                $offsets = $isOutline ? $this->outlineOffsets() : [[0, 0]];

                foreach ($offsets as [$dx, $dy]) {
                    $color = $isOutline ? 0xFFFFFF : ($isValue ? self::BLACK : self::INK);
                    $this->drawText($canvas, $text, $x + $dx, 898 + $dy, $size, $color);

                    if ($isValue) {
                        imagefilledrectangle(
                            $canvas,
                            (int) round(($margin + $x + $dx) * $scale),
                            (int) round((903 + $dy) * $scale),
                            (int) round(($margin + $x + $dx + $widths[$index]) * $scale),
                            (int) round((906 + $dy) * $scale),
                            $color,
                        );
                    }
                }

                $x += $widths[$index] + $gap;
            }
        }
    }

    /**
     * Cover the sheet, signature and stamp included, with the word "MUESTRA".
     */
    private function drawSampleMark(GdImage $canvas): void
    {
        $scale = $this->scale($canvas);
        $color = imagecolorallocatealpha($canvas, 190, 30, 45, 70);

        for ($row = 1; $row <= 5; $row++) {
            for ($column = 0; $column < 3; $column++) {
                imagettftext($canvas, $this->points(120 * $scale), 20, (int) (($column * 640 - 40) * $scale), (int) ($row * 270 * $scale), (int) $color, $this->font(), 'MUESTRA');
            }
        }
    }

    private function drawText(GdImage $canvas, string $text, float $x, float $baseline, float $size, int $color): void
    {
        $scale = $this->scale($canvas);

        imagettftext($canvas, $this->points($size * $scale), 0, (int) round(($this->margin($canvas) + $x) * $scale), (int) round($baseline * $scale), $color, $this->font(), $text);
    }

    private function scale(GdImage $canvas): float
    {
        return imagesy($canvas) / self::CANVAS_HEIGHT;
    }

    /**
     * Extra space on each side of sheets wider than the canvas.
     */
    private function margin(GdImage $canvas): float
    {
        return (imagesx($canvas) / $this->scale($canvas) - self::CANVAS_WIDTH) / 2;
    }

    /**
     * Limit drawing to the area where text is outlined, or lift the limit.
     */
    private function clipToOutline(GdImage $canvas, bool $isOutline): void
    {
        $start = $isOutline ? (int) (($this->margin($canvas) + self::OUTLINE_START) * $this->scale($canvas)) : 0;

        imagesetclip($canvas, $start, 0, imagesx($canvas) - 1, imagesy($canvas) - 1);
    }

    /**
     * @return list<array{float, float}>
     */
    private function outlineOffsets(): array
    {
        return array_map(fn (int $step): array => [6 * cos($step * M_PI / 12), 6 * sin($step * M_PI / 12)], range(0, 23));
    }

    /**
     * Width of the text in canvas pixels, measured large to avoid rounding.
     */
    private function textWidth(string $text, float $size): float
    {
        $box = imagettfbbox($this->points($size * 10), 0, $this->font(), $text);

        if ($box === false) {
            throw new RuntimeException('The certificate font could not be read.');
        }

        return max(1, $box[2] - $box[0]) / 10;
    }

    /**
     * GD measures fonts in points at 96 DPI.
     */
    private function points(float $pixels): float
    {
        return $pixels * 0.75;
    }

    private function font(): string
    {
        return resource_path('certificates/fonts/Jost-BoldItalic.ttf');
    }
}
