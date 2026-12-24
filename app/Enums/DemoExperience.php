<?php

namespace App\Enums;

/**
 * Demo accounts, each one a real seeded user (see DemoUserSeeder).
 */
enum DemoExperience: string
{
    case SuperAdmin = 'super-admin';
    case Admin = 'admin';
    case Student = 'student';

    /**
     * Whether anyone can enter without a password. Only the read-only student
     * can: the staff accounts see personal data and use the login form.
     */
    public function isPublic(): bool
    {
        return $this === self::Student && config('demo.quick_access');
    }

    public function role(): UserRole
    {
        return match ($this) {
            self::SuperAdmin => UserRole::SuperAdmin,
            self::Admin => UserRole::Admin,
            self::Student => UserRole::Student,
        };
    }

    /**
     * Fictitious person behind this demo account.
     *
     * @return array{name: string, email: string, title: string}
     */
    public function profile(): array
    {
        return match ($this) {
            self::SuperAdmin => [
                'name' => 'Mariela Torres',
                'email' => 'mariela.torres@academiacolibri.edu.ni',
                'title' => 'Directora general',
            ],
            self::Admin => [
                'name' => 'Carlos Méndez',
                'email' => 'carlos.mendez@academiacolibri.edu.ni',
                'title' => 'Coordinador académico',
            ],
            self::Student => [
                'name' => 'Sofía Ramírez',
                'email' => 'sofia.ramirez@alumnos.academiacolibri.edu.ni',
                'title' => 'Alumna · Diseño y Producción',
            ],
        };
    }
}
