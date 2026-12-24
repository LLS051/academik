<?php

namespace App\Support\Demo;

/**
 * Fictitious platform accounts. The first three match the demo experiences
 * selectable on the login screen.
 */
class DemoUsers
{
    /**
     * @return list<array{id: int, name: string, email: string, role: string, status: string, registeredAt: string}>
     */
    public static function all(): array
    {
        return [
            ['id' => 1, 'name' => 'Mariela Torres', 'email' => 'mariela.torres@academiacolibri.edu.ni', 'role' => 'super-admin', 'status' => 'active', 'registeredAt' => '2025-01-15'],
            ['id' => 2, 'name' => 'Carlos Méndez', 'email' => 'carlos.mendez@academiacolibri.edu.ni', 'role' => 'admin', 'status' => 'active', 'registeredAt' => '2025-02-03'],
            ['id' => 3, 'name' => 'Sofía Ramírez', 'email' => 'sofia.ramirez@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-02-10'],
            ['id' => 4, 'name' => 'Verónica Aguilar', 'email' => 'veronica.aguilar@academiacolibri.edu.ni', 'role' => 'admin', 'status' => 'active', 'registeredAt' => '2025-03-21'],
            ['id' => 5, 'name' => 'Patricia Herrera', 'email' => 'patricia.herrera@academiacolibri.edu.ni', 'role' => 'admin', 'status' => 'active', 'registeredAt' => '2025-04-08'],
            ['id' => 6, 'name' => 'Ramiro Zelaya', 'email' => 'ramiro.zelaya@academiacolibri.edu.ni', 'role' => 'admin', 'status' => 'inactive', 'registeredAt' => '2025-05-12'],
            ['id' => 7, 'name' => 'Diego Castillo', 'email' => 'diego.castillo@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-02-11'],
            ['id' => 8, 'name' => 'Valeria Núñez', 'email' => 'valeria.nunez@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-02-12'],
            ['id' => 9, 'name' => 'Andrés Palacios', 'email' => 'andres.palacios@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-02-14'],
            ['id' => 10, 'name' => 'Camila Rocha', 'email' => 'camila.rocha@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-03-02'],
            ['id' => 11, 'name' => 'Javier Montenegro', 'email' => 'javier.montenegro@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'inactive', 'registeredAt' => '2026-03-05'],
            ['id' => 12, 'name' => 'Isabella Cruz', 'email' => 'isabella.cruz@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-03-18'],
            ['id' => 13, 'name' => 'Mateo Solórzano', 'email' => 'mateo.solorzano@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-04-07'],
            ['id' => 14, 'name' => 'Daniela Pineda', 'email' => 'daniela.pineda@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-04-22'],
            ['id' => 15, 'name' => 'Sebastián Ortega', 'email' => 'sebastian.ortega@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-05-09'],
            ['id' => 16, 'name' => 'Lucía Martínez', 'email' => 'lucia.martinez@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'inactive', 'registeredAt' => '2026-05-27'],
            ['id' => 17, 'name' => 'Gabriel Úbeda', 'email' => 'gabriel.ubeda@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-06-15'],
            ['id' => 18, 'name' => 'Mariana Téllez', 'email' => 'mariana.tellez@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-07-03'],
            ['id' => 19, 'name' => 'Fernando Blandón', 'email' => 'fernando.blandon@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-08-11'],
            ['id' => 20, 'name' => 'Ana Lucía Vargas', 'email' => 'analucia.vargas@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-09-01'],
            ['id' => 21, 'name' => 'Ricardo Sandino', 'email' => 'ricardo.sandino@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-10-14'],
            ['id' => 22, 'name' => 'Paola Gaitán', 'email' => 'paola.gaitan@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-11-20'],
            ['id' => 23, 'name' => 'Emilio Rugama', 'email' => 'emilio.rugama@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-12-04'],
            ['id' => 24, 'name' => 'Natalia Cuadra', 'email' => 'natalia.cuadra@alumnos.academiacolibri.edu.ni', 'role' => 'user', 'status' => 'active', 'registeredAt' => '2026-12-09'],
        ];
    }
}
