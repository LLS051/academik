<?php

namespace App\Support\Demo;

/**
 * Fictitious provider directory of the visual prototype.
 */
class DemoProviders
{
    /**
     * @return list<array{slug: string, name: string, category: string, contactName: string, email: string, phone: string, website: string, city: string, description: string, materialsCount: int}>
     */
    public static function all(): array
    {
        $materialsPerProvider = array_count_values(array_column(DemoMaterials::all(), 'providerSlug'));

        return array_map(fn (array $provider): array => [
            ...$provider,
            'materialsCount' => $materialsPerProvider[$provider['slug']] ?? 0,
        ], self::records());
    }

    /**
     * @return array{slug: string, name: string, category: string, contactName: string, email: string, phone: string, website: string, city: string, description: string, materialsCount: int}|null
     */
    public static function find(string $slug): ?array
    {
        return collect(self::all())->firstWhere('slug', $slug);
    }

    /**
     * Provider name indexed by slug.
     *
     * @return array<string, string>
     */
    public static function names(): array
    {
        return array_column(self::records(), 'name', 'slug');
    }

    /**
     * @return list<array{slug: string, name: string, category: string, contactName: string, email: string, phone: string, website: string, city: string, description: string}>
     */
    private static function records(): array
    {
        return [
            [
                'slug' => 'papeleria-central',
                'name' => 'Papelería Central',
                'category' => 'Papelería',
                'contactName' => 'Rosa Elena Gutiérrez',
                'email' => 'ventas@papeleriacentral.example',
                'phone' => '+505 2250 1184',
                'website' => 'https://papeleriacentral.example',
                'city' => 'Managua',
                'description' => 'Distribuidor de papel bond, cartulinas y papeles especiales para impresión y presentación de trabajos académicos.',
            ],
            [
                'slug' => 'imprenta-el-lago',
                'name' => 'Imprenta El Lago',
                'category' => 'Impresión',
                'contactName' => 'Julio César Arana',
                'email' => 'cotizaciones@imprentaellago.example',
                'phone' => '+505 2552 3307',
                'website' => 'https://imprentaellago.example',
                'city' => 'Granada',
                'description' => 'Impresión offset y digital, encuadernación y acabados para tesis, revistas y material didáctico.',
            ],
            [
                'slug' => 'maderas-del-norte',
                'name' => 'Maderas del Norte',
                'category' => 'Madera y tableros',
                'contactName' => 'Francisco Rivera',
                'email' => 'pedidos@maderasdelnorte.example',
                'phone' => '+505 2713 4520',
                'website' => 'https://maderasdelnorte.example',
                'city' => 'Estelí',
                'description' => 'Tableros MDF, balsa y madera de pino cortada a medida para maquetas y prototipos.',
            ],
            [
                'slug' => 'acrilicos-pacifico',
                'name' => 'Acrílicos Pacífico',
                'category' => 'Plásticos y acrílicos',
                'contactName' => 'Daniela Morales',
                'email' => 'info@acrilicospacifico.example',
                'phone' => '+505 2311 8842',
                'website' => 'https://acrilicospacifico.example',
                'city' => 'León',
                'description' => 'Láminas de acrílico, PVC espumado y servicio de corte láser para exhibiciones y señalética.',
            ],
            [
                'slug' => 'tintas-y-color',
                'name' => 'Tintas & Color',
                'category' => 'Tintas y pinturas',
                'contactName' => 'Marcela Chavarría',
                'email' => 'ventas@tintasycolor.example',
                'phone' => '+505 2266 7015',
                'website' => 'https://tintasycolor.example',
                'city' => 'Managua',
                'description' => 'Tintas para plotter e impresoras de inyección, pinturas acrílicas y consumibles de serigrafía.',
            ],
            [
                'slug' => 'ferreteria-la-union',
                'name' => 'Ferretería La Unión',
                'category' => 'Ferretería',
                'contactName' => 'Roberto Espinoza',
                'email' => 'atencion@ferreterialaunion.example',
                'phone' => '+505 2522 0931',
                'website' => 'https://ferreterialaunion.example',
                'city' => 'Masaya',
                'description' => 'Herramientas de corte, adhesivos industriales y accesorios para talleres de producción.',
            ],
            [
                'slug' => 'tecnosuministros',
                'name' => 'TecnoSuministros',
                'category' => 'Tecnología',
                'contactName' => 'Andrea Lacayo',
                'email' => 'empresas@tecnosuministros.example',
                'phone' => '+505 2278 5560',
                'website' => 'https://tecnosuministros.example',
                'city' => 'Managua',
                'description' => 'Equipos de cómputo, memorias, tabletas gráficas y licencias educativas.',
            ],
            [
                'slug' => 'carton-y-empaques',
                'name' => 'Cartón y Empaques del Pacífico',
                'category' => 'Empaques',
                'contactName' => 'Luis Alberto Mairena',
                'email' => 'ventas@cartonyempaques.example',
                'phone' => '+505 2341 2276',
                'website' => 'https://cartonyempaques.example',
                'city' => 'Chinandega',
                'description' => 'Cartón corrugado, cartón gris y cajas a medida para prototipos de empaque.',
            ],
            [
                'slug' => 'arte-y-dibujo',
                'name' => 'Arte & Dibujo Studio',
                'category' => 'Material artístico',
                'contactName' => 'Gabriela Somarriba',
                'email' => 'hola@arteydibujo.example',
                'phone' => '+505 2254 9908',
                'website' => 'https://arteydibujo.example',
                'city' => 'Managua',
                'description' => 'Marcadores, escalímetros, papeles de dibujo técnico y material de bellas artes.',
            ],
            [
                'slug' => 'textiles-masaya',
                'name' => 'Textiles Masaya',
                'category' => 'Textiles',
                'contactName' => 'Ernesto Calero',
                'email' => 'contacto@textilesmasaya.example',
                'phone' => '+505 2522 6614',
                'website' => 'https://textilesmasaya.example',
                'city' => 'Masaya',
                'description' => 'Telas de algodón, manta y lona para proyectos de diseño textil y exhibición.',
            ],
        ];
    }
}
