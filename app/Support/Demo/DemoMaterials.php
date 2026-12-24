<?php

namespace App\Support\Demo;

/**
 * Fictitious materials catalog. Reference prices are expressed in córdobas (NIO).
 */
class DemoMaterials
{
    /**
     * @return list<array{id: int, name: string, description: string, category: string, unit: string, referencePrice: float, availability: string, providerSlug: string, providerName: string}>
     */
    public static function all(): array
    {
        $providerNames = DemoProviders::names();

        return array_map(fn (array $material): array => [
            ...$material,
            'providerName' => $providerNames[$material['providerSlug']],
        ], self::records());
    }

    /**
     * @return list<array{id: int, name: string, description: string, category: string, unit: string, referencePrice: float, availability: string, providerSlug: string}>
     */
    private static function records(): array
    {
        return [
            ['id' => 1, 'name' => 'Papel bond 75 g carta', 'description' => 'Resma de 500 hojas para impresión de documentos y borradores.', 'category' => 'Papel y cartón', 'unit' => 'resma', 'referencePrice' => 245.00, 'availability' => 'in-stock', 'providerSlug' => 'papeleria-central'],
            ['id' => 2, 'name' => 'Cartulina opalina 250 g', 'description' => 'Paquete de 100 pliegos tamaño carta, ideal para portadas y tarjetas.', 'category' => 'Papel y cartón', 'unit' => 'paquete', 'referencePrice' => 410.00, 'availability' => 'in-stock', 'providerSlug' => 'papeleria-central'],
            ['id' => 3, 'name' => 'Papel couché 150 g tabloide', 'description' => 'Pliegos brillantes para afiches y piezas de portafolio.', 'category' => 'Papel y cartón', 'unit' => 'pliego', 'referencePrice' => 18.50, 'availability' => 'low-stock', 'providerSlug' => 'papeleria-central'],
            ['id' => 4, 'name' => 'Impresión láser a color', 'description' => 'Servicio de impresión digital tamaño carta por cara.', 'category' => 'Servicios de impresión', 'unit' => 'página', 'referencePrice' => 9.00, 'availability' => 'in-stock', 'providerSlug' => 'imprenta-el-lago'],
            ['id' => 5, 'name' => 'Encuadernación en pasta dura', 'description' => 'Empastado con grabado dorado para tesis y memorias.', 'category' => 'Servicios de impresión', 'unit' => 'unidad', 'referencePrice' => 650.00, 'availability' => 'in-stock', 'providerSlug' => 'imprenta-el-lago'],
            ['id' => 6, 'name' => 'Ploteo de planos 90 cm', 'description' => 'Impresión en papel bond de gran formato por metro lineal.', 'category' => 'Servicios de impresión', 'unit' => 'metro', 'referencePrice' => 95.00, 'availability' => 'in-stock', 'providerSlug' => 'imprenta-el-lago'],
            ['id' => 7, 'name' => 'Tablero MDF 3 mm', 'description' => 'Plancha de 1.22 × 2.44 m para bases y estructuras de maqueta.', 'category' => 'Madera', 'unit' => 'plancha', 'referencePrice' => 520.00, 'availability' => 'in-stock', 'providerSlug' => 'maderas-del-norte'],
            ['id' => 8, 'name' => 'Lámina de balsa 2 mm', 'description' => 'Lámina liviana de 10 × 90 cm para detalles y fachadas.', 'category' => 'Madera', 'unit' => 'lámina', 'referencePrice' => 85.00, 'availability' => 'low-stock', 'providerSlug' => 'maderas-del-norte'],
            ['id' => 9, 'name' => 'Acrílico transparente 3 mm', 'description' => 'Lámina de 60 × 90 cm para vitrinas y ventanales de maqueta.', 'category' => 'Acrílico y plásticos', 'unit' => 'lámina', 'referencePrice' => 780.00, 'availability' => 'in-stock', 'providerSlug' => 'acrilicos-pacifico'],
            ['id' => 10, 'name' => 'PVC espumado 5 mm', 'description' => 'Plancha blanca de 1.22 × 2.44 m para señalética y exhibidores.', 'category' => 'Acrílico y plásticos', 'unit' => 'plancha', 'referencePrice' => 1450.00, 'availability' => 'out-of-stock', 'providerSlug' => 'acrilicos-pacifico'],
            ['id' => 11, 'name' => 'Corte láser', 'description' => 'Servicio de corte y grabado láser por minuto de máquina.', 'category' => 'Acrílico y plásticos', 'unit' => 'minuto', 'referencePrice' => 22.00, 'availability' => 'in-stock', 'providerSlug' => 'acrilicos-pacifico'],
            ['id' => 12, 'name' => 'Tinta pigmentada para plotter', 'description' => 'Cartucho de 130 ml compatible con plotters de gran formato.', 'category' => 'Tintas y pinturas', 'unit' => 'cartucho', 'referencePrice' => 1980.00, 'availability' => 'low-stock', 'providerSlug' => 'tintas-y-color'],
            ['id' => 13, 'name' => 'Pintura acrílica 250 ml', 'description' => 'Pintura de secado rápido para acabados de maquetas.', 'category' => 'Tintas y pinturas', 'unit' => 'frasco', 'referencePrice' => 160.00, 'availability' => 'in-stock', 'providerSlug' => 'tintas-y-color'],
            ['id' => 14, 'name' => 'Pegamento de contacto 1/4 gal', 'description' => 'Adhesivo de alta resistencia para madera, cartón y acrílico.', 'category' => 'Adhesivos y herramientas', 'unit' => 'galón', 'referencePrice' => 380.00, 'availability' => 'in-stock', 'providerSlug' => 'ferreteria-la-union'],
            ['id' => 15, 'name' => 'Cuchilla de precisión', 'description' => 'Bisturí con 5 hojas de repuesto para cortes finos.', 'category' => 'Adhesivos y herramientas', 'unit' => 'unidad', 'referencePrice' => 140.00, 'availability' => 'in-stock', 'providerSlug' => 'ferreteria-la-union'],
            ['id' => 16, 'name' => 'Memoria USB 64 GB', 'description' => 'Unidad para respaldo y entrega de proyectos digitales.', 'category' => 'Tecnología', 'unit' => 'unidad', 'referencePrice' => 320.00, 'availability' => 'in-stock', 'providerSlug' => 'tecnosuministros'],
            ['id' => 17, 'name' => 'Tableta gráfica básica', 'description' => 'Tableta con lápiz sensible a la presión para ilustración digital.', 'category' => 'Tecnología', 'unit' => 'unidad', 'referencePrice' => 2950.00, 'availability' => 'low-stock', 'providerSlug' => 'tecnosuministros'],
            ['id' => 18, 'name' => 'Cartón gris 2 mm', 'description' => 'Pliego de 70 × 100 cm para estructuras y empaques.', 'category' => 'Papel y cartón', 'unit' => 'pliego', 'referencePrice' => 65.00, 'availability' => 'in-stock', 'providerSlug' => 'carton-y-empaques'],
            ['id' => 19, 'name' => 'Set de marcadores para diseño', 'description' => 'Estuche de 24 marcadores de doble punta a base de alcohol.', 'category' => 'Material artístico', 'unit' => 'estuche', 'referencePrice' => 1150.00, 'availability' => 'in-stock', 'providerSlug' => 'arte-y-dibujo'],
            ['id' => 20, 'name' => 'Lona de algodón cruda', 'description' => 'Tela resistente de 1.50 m de ancho para prototipos textiles.', 'category' => 'Textiles', 'unit' => 'metro', 'referencePrice' => 135.00, 'availability' => 'in-stock', 'providerSlug' => 'textiles-masaya'],
        ];
    }
}
