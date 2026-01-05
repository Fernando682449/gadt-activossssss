<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssetType;
use App\Models\Location;

class BaseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Computadora', 'Impresora', 'Router', 'Monitor', 'Teclado', 'Mouse'];

        foreach ($types as $name) {
            AssetType::firstOrCreate(['name' => $name]);
        }

        Location::firstOrCreate(['name' => 'DTI'], ['description' => 'Dirección de Tecnología']);
        Location::firstOrCreate(['name' => 'Contabilidad'], ['description' => null]);
        Location::firstOrCreate(['name' => 'RRHH'], ['description' => null]);
    }
}
