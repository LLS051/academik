<?php

namespace App\Support\Demo;

/**
 * Sample documents of the base courses, used to seed the database. They have no
 * real file.
 */
class DemoDocuments
{
    /**
     * @return list<array{name: string, category: string, courseSlug: string, fileType: string, sizeBytes: int, updatedAt: string, status: string}>
     */
    public static function records(): array
    {
        return [
            ['name' => 'Guía de inicio del curso', 'category' => 'Guía', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'pdf', 'sizeBytes' => 1258291, 'updatedAt' => '2026-12-08', 'status' => 'published'],
            ['name' => 'Manual de color para sublimación', 'category' => 'Manual', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'pdf', 'sizeBytes' => 8808038, 'updatedAt' => '2026-11-30', 'status' => 'published'],
            ['name' => 'Plantilla para taza de 11 oz', 'category' => 'Plantilla', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'docx', 'sizeBytes' => 655360, 'updatedAt' => '2026-11-21', 'status' => 'published'],
            ['name' => 'Teoría del color', 'category' => 'Presentación', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'pptx', 'sizeBytes' => 13212058, 'updatedAt' => '2026-11-14', 'status' => 'published'],
            ['name' => 'Rúbrica del proyecto final', 'category' => 'Rúbrica', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'pdf', 'sizeBytes' => 327680, 'updatedAt' => '2026-12-02', 'status' => 'published'],
            ['name' => 'Clase grabada: diseño para tazas', 'category' => 'Video', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'fileType' => 'video', 'sizeBytes' => 297795584, 'updatedAt' => '2026-10-29', 'status' => 'published'],
            ['name' => 'Guía de sublimación en tazas', 'category' => 'Guía', 'courseSlug' => 'sublimacion-y-dtf', 'fileType' => 'pdf', 'sizeBytes' => 2936013, 'updatedAt' => '2026-12-09', 'status' => 'published'],
            ['name' => 'Tabla de tiempos y temperaturas', 'category' => 'Lectura', 'courseSlug' => 'sublimacion-y-dtf', 'fileType' => 'xlsx', 'sizeBytes' => 215040, 'updatedAt' => '2026-11-25', 'status' => 'published'],
            ['name' => 'Plantilla de cotización de estampados', 'category' => 'Plantilla', 'courseSlug' => 'sublimacion-y-dtf', 'fileType' => 'xlsx', 'sizeBytes' => 184320, 'updatedAt' => '2026-11-18', 'status' => 'published'],
            ['name' => 'Preparación de archivos para DTF', 'category' => 'Presentación', 'courseSlug' => 'sublimacion-y-dtf', 'fileType' => 'pptx', 'sizeBytes' => 15833498, 'updatedAt' => '2026-11-05', 'status' => 'published'],
            ['name' => 'Muestrario de textiles', 'category' => 'Lectura', 'courseSlug' => 'sublimacion-y-dtf', 'fileType' => 'image', 'sizeBytes' => 4823450, 'updatedAt' => '2026-10-22', 'status' => 'draft'],
            ['name' => 'Manual de la Silhouette Cameo', 'category' => 'Manual', 'courseSlug' => 'cameo-y-cricut', 'fileType' => 'pdf', 'sizeBytes' => 1992294, 'updatedAt' => '2026-12-04', 'status' => 'published'],
            ['name' => 'Guía de tipos de vinil', 'category' => 'Guía', 'courseSlug' => 'cameo-y-cricut', 'fileType' => 'pdf', 'sizeBytes' => 3460301, 'updatedAt' => '2026-11-27', 'status' => 'published'],
            ['name' => 'Lista de materiales para corte', 'category' => 'Plantilla', 'courseSlug' => 'cameo-y-cricut', 'fileType' => 'xlsx', 'sizeBytes' => 98304, 'updatedAt' => '2026-11-19', 'status' => 'published'],
            ['name' => 'Tutorial: primer sticker en Cricut', 'category' => 'Video', 'courseSlug' => 'cameo-y-cricut', 'fileType' => 'video', 'sizeBytes' => 432013312, 'updatedAt' => '2026-11-08', 'status' => 'published'],
            ['name' => 'Rúbrica del proyecto de stickers', 'category' => 'Rúbrica', 'courseSlug' => 'cameo-y-cricut', 'fileType' => 'pdf', 'sizeBytes' => 286720, 'updatedAt' => '2026-12-01', 'status' => 'draft'],
            ['name' => 'Guía para definir a tu cliente ideal', 'category' => 'Guía', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'pdf', 'sizeBytes' => 1153434, 'updatedAt' => '2026-12-07', 'status' => 'published'],
            ['name' => 'Manual de ventas por WhatsApp', 'category' => 'Manual', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'pdf', 'sizeBytes' => 5662310, 'updatedAt' => '2026-11-28', 'status' => 'published'],
            ['name' => 'Plantilla de calendario de publicaciones', 'category' => 'Plantilla', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'docx', 'sizeBytes' => 430080, 'updatedAt' => '2026-11-20', 'status' => 'published'],
            ['name' => 'Cómo fotografiar tus productos', 'category' => 'Presentación', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'pptx', 'sizeBytes' => 10276045, 'updatedAt' => '2026-11-12', 'status' => 'published'],
            ['name' => 'Ideas de promociones por temporada', 'category' => 'Lectura', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'pdf', 'sizeBytes' => 7549747, 'updatedAt' => '2026-10-30', 'status' => 'archived'],
            ['name' => 'Rúbrica del plan de marketing', 'category' => 'Rúbrica', 'courseSlug' => 'marketing-para-emprendedores', 'fileType' => 'pdf', 'sizeBytes' => 245760, 'updatedAt' => '2026-12-03', 'status' => 'published'],
        ];
    }
}
