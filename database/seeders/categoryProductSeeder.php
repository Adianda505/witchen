<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Frozen Food',
            'Kue',
            'Minuman',
            'Kue Basah',
            'Camilan',
            'Roti & Bakery',
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate([
                'nama_kategori' => $category,
            ]);
        }
    }
}