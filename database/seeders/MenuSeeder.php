<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'name' => 'Nasi Goreng',
            'category' => 'makanan',
            'price' => 15000,
            'description' => 'Nasi goreng spesial dengan telur dan ayam'
        ]);

        Menu::create([
            'name' => 'Ayam Bakar',
            'category' => 'makanan',
            'price' => 20000,
            'description' => 'Ayam bakar dengan bumbu rempah'
        ]);

        Menu::create([
            'name' => 'Es Teh',
            'category' => 'minuman',
            'price' => 5000,
            'description' => 'Es teh manis segar'
        ]);

        Menu::create([
            'name' => 'Jus Jeruk',
            'category' => 'minuman',
            'price' => 8000,
            'description' => 'Jus jeruk segar tanpa gula'
        ]);
    }
}
