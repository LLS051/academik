<?php

namespace App\Support\Demo;

/**
 * Fictitious certificates issued to demo students.
 */
class DemoCertificates
{
    public const STUDENT_NAME = 'Sofía Ramírez';

    /**
     * @return list<array{id: int, code: string, name: string, courseSlug: string, courseName: string, studentName: string, issuedAt: string, status: string}>
     */
    public static function all(): array
    {
        $courseNames = DemoCourses::names();

        return array_map(fn (array $certificate): array => [
            ...$certificate,
            'name' => 'Certificado de finalización',
            'courseName' => $courseNames[$certificate['courseSlug']],
        ], self::records());
    }

    /**
     * @return list<array{id: int, code: string, courseSlug: string, studentName: string, issuedAt: string, status: string}>
     */
    private static function records(): array
    {
        return [
            ['id' => 1, 'code' => 'AC-2026-00148', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'studentName' => 'Sofía Ramírez', 'issuedAt' => '2026-11-28', 'status' => 'issued'],
            ['id' => 3, 'code' => 'AC-2026-00163', 'courseSlug' => 'sublimacion-y-dtf', 'studentName' => 'Sofía Ramírez', 'issuedAt' => '2026-12-18', 'status' => 'pending'],
            ['id' => 4, 'code' => 'AC-2026-00112', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'studentName' => 'Diego Castillo', 'issuedAt' => '2026-11-28', 'status' => 'issued'],
            ['id' => 5, 'code' => 'AC-2026-00113', 'courseSlug' => 'diseno-grafico-para-sublimacion', 'studentName' => 'Valeria Núñez', 'issuedAt' => '2026-11-28', 'status' => 'issued'],
            ['id' => 6, 'code' => 'AC-2026-00120', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Andrés Palacios', 'issuedAt' => '2026-11-14', 'status' => 'issued'],
            ['id' => 7, 'code' => 'AC-2026-00121', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Camila Rocha', 'issuedAt' => '2026-11-14', 'status' => 'issued'],
            ['id' => 8, 'code' => 'AC-2026-00098', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Javier Montenegro', 'issuedAt' => '2026-09-30', 'status' => 'revoked'],
            ['id' => 9, 'code' => 'AC-2026-00134', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Isabella Cruz', 'issuedAt' => '2026-12-05', 'status' => 'issued'],
            ['id' => 10, 'code' => 'AC-2026-00139', 'courseSlug' => 'cameo-y-cricut', 'studentName' => 'Mateo Solórzano', 'issuedAt' => '2026-12-12', 'status' => 'pending'],
            ['id' => 11, 'code' => 'AC-2026-00140', 'courseSlug' => 'cameo-y-cricut', 'studentName' => 'Daniela Pineda', 'issuedAt' => '2026-12-12', 'status' => 'pending'],
            ['id' => 12, 'code' => 'AC-2026-00127', 'courseSlug' => 'sublimacion-y-dtf', 'studentName' => 'Sebastián Ortega', 'issuedAt' => '2026-11-21', 'status' => 'issued'],
            ['id' => 13, 'code' => 'AC-2026-00144', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Gabriel Úbeda', 'issuedAt' => '2026-12-19', 'status' => 'pending'],
            ['id' => 14, 'code' => 'AC-2026-00131', 'courseSlug' => 'sublimacion-y-dtf', 'studentName' => 'Mariana Téllez', 'issuedAt' => '2026-11-21', 'status' => 'issued'],
            ['id' => 15, 'code' => 'AC-2026-00136', 'courseSlug' => 'marketing-para-emprendedores', 'studentName' => 'Fernando Blandón', 'issuedAt' => '2026-12-05', 'status' => 'issued'],
        ];
    }
}
