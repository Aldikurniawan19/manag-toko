<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Toy;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin & Pelanggan
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Lebih aman pakai Hash::make
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);

        // 2. Data Kategori
        $cat1 = Category::create([
            'name' => 'Action Figure', 
            'description' => 'Custom karakter'
        ]);
        
        $cat2 = Category::create([
            'name' => 'Wooden Toy', 
            'description' => 'Mainan edukasi kayu'
        ]);

        // 3. Data Mainan
        Toy::create([
            'category_id' => $cat1->id,
            'name' => 'Gundam Custom Paint',
            'material' => 'Resin',
            'price' => 500000,
            'description' => 'Gundam rakitan dengan cat custom'
        ]);

        Toy::create([
            'category_id' => $cat2->id,
            'name' => 'Puzzle Kayu Nama',
            'material' => 'Kayu Jati',
            'price' => 150000,
            'description' => 'Puzzle kayu edukasi anak'
        ]);

        Toy::create([
            'category_id' => $cat1->id,
            'name' => 'Miniatur Diorama Room',
            'material' => 'PVC',
            'price' => 850000,
            'description' => 'Diorama kamar skala 1:12'
        ]);
    }
}