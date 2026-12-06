<?php

namespace Database\Seeders;

use App\Models\FoodSurplus;
use Illuminate\Database\Seeder;

class FoodSurplusSeeder extends Seeder
{
    public function run(): void
    {
        FoodSurplus::create([
            'title' => 'Roti Manis Sisa Produksi',
            'description' => 'Masih layak konsumsi dan dikemas rapi.',
            'quantity' => 12,
            'unit' => 'pcs',
            'expired_at' => now()->addDays(2)->toDateString(),
            'location' => 'Gudang Utama',
            'status' => 'available',
        ]);
    }
}