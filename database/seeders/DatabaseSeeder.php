<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya buat admin — tidak ada produk & brand dari seeder
        User::firstOrCreate(
            ['email' => 'admin@re-vouge.com'],
            [
                'name'     => 'Admin Re-Vouge',
                'password' => bcrypt('password'),
                'is_admin' => true,
            ]
        );

        // Kategori dasar
        $categories = ['Tops', 'Bottoms', 'Outerwear', 'Shoes', 'Bags', 'Accessories'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($cat)],
                ['name' => $cat]
            );
        }

        // Brand & Produk TIDAK dibuat dari seeder
        // Admin bisa tambah brand & produk sendiri dari panel admin
    }
}