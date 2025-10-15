<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Unidad', 'symbol' => 'ud', 'description' => 'Unidad individual'],
            ['name' => 'Caja', 'symbol' => 'cj', 'description' => 'Caja de productos'],
            ['name' => 'Paquete', 'symbol' => 'pq', 'description' => 'Paquete de productos'],
            ['name' => 'Litro', 'symbol' => 'lt', 'description' => 'Litro de líquido'],
            ['name' => 'Kilogramo', 'symbol' => 'kg', 'description' => 'Kilogramo de peso'],
            ['name' => 'Gramo', 'symbol' => 'g', 'description' => 'Gramo de peso'],
            ['name' => 'Mililitro', 'symbol' => 'ml', 'description' => 'Mililitro de líquido'],
            ['name' => 'Botella', 'symbol' => 'bot', 'description' => 'Botella'],
            ['name' => 'Lata', 'symbol' => 'lata', 'description' => 'Lata de producto'],
            ['name' => 'Saco', 'symbol' => 'saco', 'description' => 'Saco de producto'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['symbol' => $unit['symbol']],
                $unit
            );
        }
    }
}
