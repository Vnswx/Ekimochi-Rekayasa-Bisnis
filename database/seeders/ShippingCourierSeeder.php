<?php

namespace Database\Seeders;

use App\Models\ShippingCourier;
use Illuminate\Database\Seeder;

class ShippingCourierSeeder extends Seeder
{
    public function run(): void
    {
        $couriers = [
            ['name' => 'JNE Reguler', 'base_fee' => 10000, 'per_km' => 1200],
            ['name' => 'J&T Express', 'base_fee' => 9000, 'per_km' => 1100],
            ['name' => 'SiCepat BEST', 'base_fee' => 8000, 'per_km' => 1000],
            ['name' => 'GoSend Chilled', 'base_fee' => 20000, 'per_km' => 2000],
            ['name' => 'GrabExpress Cool', 'base_fee' => 18000, 'per_km' => 1800],
        ];

        foreach ($couriers as $courier) {
            ShippingCourier::firstOrCreate(['name' => $courier['name']], $courier);
        }

        $this->command?->info('Kurir pengiriman siap: ' . ShippingCourier::count() . ' kurir.');
    }
}
