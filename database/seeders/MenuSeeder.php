<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::insert([
            [
                'name' => 'Nasi Goreng Nusantara',
                'description' => 'Nasi goreng rempah khas Indonesia',
                'price' => 25000,
                'category' => 'makanan'
            ],
            [
                'name' => 'Sate Ayam Madura',
                'description' => 'Sate ayam dengan bumbu kacang',
                'price' => 30000,
                'category' => 'makanan'
            ],
            [
                'name' => 'Es Teh Manis',
                'description' => 'Teh hitam manis dingin',
                'price' => 8000,
                'category' => 'minuman'
            ],
        ]);
    }
}
