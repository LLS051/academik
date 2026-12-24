<?php

namespace Database\Seeders;

use App\Models\Provider;
use App\Support\Demo\DemoMaterials;
use App\Support\Demo\DemoProviders;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Fill an empty catalog with sample providers and materials. A catalog in
     * use is left untouched, so deleted samples do not come back.
     */
    public function run(): void
    {
        if (Provider::query()->exists()) {
            return;
        }

        $materials = collect(DemoMaterials::all())->groupBy('providerSlug');

        foreach (DemoProviders::all() as $record) {
            $provider = Provider::query()->create([
                'slug' => $record['slug'],
                'name' => $record['name'],
                'category' => $record['category'],
                'city' => $record['city'],
                'contact_name' => $record['contactName'],
                'email' => $record['email'],
                'phone' => $record['phone'],
                'website' => $record['website'],
                'description' => $record['description'],
            ]);

            foreach ($materials->get($record['slug'], []) as $material) {
                $provider->materials()->create([
                    'name' => $material['name'],
                    'description' => $material['description'],
                    'category' => $material['category'],
                    'unit' => $material['unit'],
                    'reference_price' => $material['referencePrice'],
                    'availability' => $material['availability'],
                ]);
            }
        }
    }
}
