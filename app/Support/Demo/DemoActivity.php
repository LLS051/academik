<?php

namespace App\Support\Demo;

/**
 * Recent activity feed of the administrative dashboard.
 */
class DemoActivity
{
    /**
     * @return list<array{id: int, type: string, title: string, description: string, occurredAt: string}>
     */
    public static function recent(): array
    {
        return [
            ['id' => 1, 'type' => 'user', 'title' => 'Nuevo alumno registrado', 'description' => 'Natalia Cuadra se unió a la plataforma.', 'occurredAt' => '2026-12-09T16:42:00'],
            ['id' => 2, 'type' => 'document', 'title' => 'Documento agregado', 'description' => 'Guía de sublimación en tazas · Sublimación y estampado DTF.', 'occurredAt' => '2026-12-09T11:15:00'],
            ['id' => 3, 'type' => 'course', 'title' => 'Curso actualizado', 'description' => 'Marketing para emprendedores sumó una guía de cliente ideal.', 'occurredAt' => '2026-12-09T09:30:00'],
            ['id' => 4, 'type' => 'document', 'title' => 'Documento agregado', 'description' => 'Guía de inicio del curso · Diseño gráfico para sublimación.', 'occurredAt' => '2026-12-08T15:05:00'],
            ['id' => 5, 'type' => 'certificate', 'title' => 'Certificados emitidos', 'description' => '2 certificados de Marketing para emprendedores.', 'occurredAt' => '2026-12-05T10:20:00'],
            ['id' => 6, 'type' => 'user', 'title' => 'Nuevo alumno registrado', 'description' => 'Emilio Rugama se unió a la plataforma.', 'occurredAt' => '2026-12-04T13:48:00'],
            ['id' => 7, 'type' => 'course', 'title' => 'Curso actualizado', 'description' => 'Cameo y Cricut publicó el manual de la Silhouette Cameo.', 'occurredAt' => '2026-12-04T08:12:00'],
        ];
    }
}
