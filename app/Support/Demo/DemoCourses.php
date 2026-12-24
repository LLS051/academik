<?php

namespace App\Support\Demo;

/**
 * Base courses of Academia Colibrí, used to seed the database.
 */
class DemoCourses
{
    /**
     * Progress of the demo student, indexed by course slug.
     *
     * @var array<string, int>
     */
    public const STUDENT_PROGRESS = [
        'sublimacion-y-dtf' => 60,
        'cameo-y-cricut' => 35,
        'diseno-grafico-para-sublimacion' => 100,
        'marketing-para-emprendedores' => 20,
    ];

    /**
     * Lesson where the demo student left each course.
     *
     * @var array<string, string>
     */
    public const STUDENT_LESSONS = [
        'sublimacion-y-dtf' => 'Lección 4 · Tu primera taza sublimada',
        'cameo-y-cricut' => 'Lección 2 · Tipos de vinil',
        'marketing-para-emprendedores' => 'Lección 1 · Conocé a tu cliente ideal',
    ];

    /**
     * Course name indexed by slug.
     *
     * @return array<string, string>
     */
    public static function names(): array
    {
        return array_column(self::records(), 'name', 'slug');
    }

    /**
     * @return list<array{slug: string, name: string, certificateName?: string, description: string, category: string, status: string, durationHours: int, instructor: string, coverTone: string}>
     */
    public static function records(): array
    {
        return [
            [
                'slug' => 'sublimacion-y-dtf',
                'name' => 'Sublimación y estampado DTF',
                'certificateName' => 'Workshop básico de sublimación y estampado textil',
                'description' => 'Estampado de tazas, textiles y promocionales: archivos, transferencia, tiempos y temperaturas.',
                'category' => 'Producción',
                'status' => 'published',
                'durationHours' => 40,
                'instructor' => 'Ing. Ramiro Zelaya',
                'coverTone' => 'emerald',
            ],
            [
                'slug' => 'cameo-y-cricut',
                'name' => 'Cameo y Cricut',
                'description' => 'Corte de vinil, stickers y papelería creativa con Silhouette Cameo y Cricut.',
                'category' => 'Producción',
                'status' => 'published',
                'durationHours' => 36,
                'instructor' => 'Arq. Mónica Bermúdez',
                'coverTone' => 'amber',
            ],
            [
                'slug' => 'diseno-grafico-para-sublimacion',
                'name' => 'Diseño gráfico para sublimación',
                'description' => 'Color, composición y preparación de archivos para que tus diseños se impriman bien.',
                'category' => 'Diseño',
                'status' => 'published',
                'durationHours' => 48,
                'instructor' => 'Lic. Verónica Aguilar',
                'coverTone' => 'blue',
            ],
            [
                'slug' => 'marketing-para-emprendedores',
                'name' => 'Marketing para emprendedores',
                'description' => 'Cliente ideal, redes sociales, fotografía de producto y ventas por WhatsApp.',
                'category' => 'Marketing',
                'status' => 'published',
                'durationHours' => 24,
                'instructor' => 'Dra. Patricia Herrera',
                'coverTone' => 'indigo',
            ],
        ];
    }
}
