<?php

namespace App\Support\Demo;

/**
 * Indicative heat press settings. The academy must confirm them for its own
 * supplies and equipment before they are used as teaching material.
 */
class DemoTemperatures
{
    /**
     * @return list<array{technique: string, material: string, temperature: string, time: string, pressure: string}>
     */
    public static function all(): array
    {
        return [
            ['technique' => 'Sublimación', 'material' => 'Taza de cerámica', 'temperature' => '180–200 °C', 'time' => '150–180 s', 'pressure' => 'Media'],
            ['technique' => 'Sublimación', 'material' => 'Camiseta de poliéster', 'temperature' => '190–200 °C', 'time' => '45–60 s', 'pressure' => 'Media'],
            ['technique' => 'Sublimación', 'material' => 'Lámina de aluminio', 'temperature' => '195–205 °C', 'time' => '60–75 s', 'pressure' => 'Media'],
            ['technique' => 'DTF', 'material' => 'Algodón', 'temperature' => '150–160 °C', 'time' => '10–15 s', 'pressure' => 'Media a alta'],
            ['technique' => 'DTF', 'material' => 'Poliéster', 'temperature' => '130–145 °C', 'time' => '10–15 s', 'pressure' => 'Media'],
            ['technique' => 'Vinil textil', 'material' => 'Algodón', 'temperature' => '150–160 °C', 'time' => '10–15 s', 'pressure' => 'Media'],
        ];
    }
}
