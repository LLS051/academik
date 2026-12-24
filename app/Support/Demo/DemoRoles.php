<?php

namespace App\Support\Demo;

/**
 * Describes what each role can do, for the roles screen. The rules themselves
 * live in the route middleware and the policies: keep both in step.
 */
class DemoRoles
{
    private const ALL = ['view', 'create', 'update', 'delete'];

    /**
     * Modules shown as rows of the permission matrix.
     *
     * @return list<array{key: string, name: string}>
     */
    public static function modules(): array
    {
        return [
            ['key' => 'dashboard', 'name' => 'Dashboard'],
            ['key' => 'users', 'name' => 'Usuarios'],
            ['key' => 'roles', 'name' => 'Roles y permisos'],
            ['key' => 'courses', 'name' => 'Cursos'],
            ['key' => 'documents', 'name' => 'Documentación'],
            ['key' => 'certificates', 'name' => 'Certificados'],
            ['key' => 'calculator', 'name' => 'Calculadora de costos'],
            ['key' => 'materials', 'name' => 'Materiales'],
            ['key' => 'providers', 'name' => 'Proveedores'],
            ['key' => 'settings', 'name' => 'Configuración'],
        ];
    }

    /**
     * @return list<array{key: string, name: string, description: string, capabilities: list<string>, usersCount: int, permissions: array<string, list<string>>}>
     */
    public static function all(): array
    {
        $usersPerRole = array_count_values(array_column(DemoUsers::all(), 'role'));

        return [
            [
                'key' => 'super-admin',
                'name' => 'Super Admin',
                'description' => 'Control global de la plataforma y de sus administradores.',
                'capabilities' => [
                    'Control global de la plataforma',
                    'Administración de administradores',
                    'Configuración del inicio de sesión y la calculadora',
                ],
                'usersCount' => $usersPerRole['super-admin'] ?? 0,
                'permissions' => [
                    'dashboard' => ['view'],
                    'users' => ['view', 'create', 'update'],
                    'roles' => ['view'],
                    'courses' => ['view', 'create', 'update'],
                    'documents' => self::ALL,
                    'certificates' => ['view', 'create', 'update'],
                    'calculator' => ['view'],
                    'materials' => self::ALL,
                    'providers' => self::ALL,
                    'settings' => ['view', 'update'],
                ],
            ],
            [
                'key' => 'admin',
                'name' => 'Admin',
                'description' => 'Administración diaria de Academia Colibrí.',
                'capabilities' => [
                    'Administración de Academia Colibrí',
                    'Gestión de alumnos',
                    'Gestión de documentación y herramientas',
                ],
                'usersCount' => $usersPerRole['admin'] ?? 0,
                'permissions' => [
                    'dashboard' => ['view'],
                    'users' => ['view', 'create', 'update'],
                    'roles' => ['view'],
                    'courses' => ['view', 'create', 'update'],
                    'documents' => self::ALL,
                    'certificates' => ['view', 'create', 'update'],
                    'calculator' => ['view'],
                    'materials' => self::ALL,
                    'providers' => self::ALL,
                    'settings' => ['view'],
                ],
            ],
            [
                'key' => 'user',
                'name' => 'User',
                'description' => 'Alumnos con acceso al portal de aprendizaje.',
                'capabilities' => [
                    'Acceso al portal del alumno',
                    'Consulta de documentación',
                    'Utilización de herramientas',
                ],
                'usersCount' => $usersPerRole['user'] ?? 0,
                'permissions' => [
                    'dashboard' => ['view'],
                    'users' => [],
                    'roles' => [],
                    'courses' => ['view'],
                    'documents' => ['view'],
                    'certificates' => ['view'],
                    'calculator' => ['view'],
                    'materials' => ['view'],
                    'providers' => ['view'],
                    'settings' => [],
                ],
            ],
        ];
    }
}
