<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProdukMakananSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Frozen Food',
            'Kue',
            'Minuman',
            'Kue Basah',
            'Camilan',
            'Bolu',
            'Makanan Ringan',
        ];

        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category] = Category::firstOrCreate([
                'nama_kategori' => $category,
            ])->id;
        }

        $products = [
            [
                'category_id' => $categoryIds['Bolu'],
                'nama_produk' => 'Bolu Kukus Coklat',
                'deskripsi' => 'Bolu kukus coklat empuk dengan rasa manis lembut.',
                'harga' => 5000,
                'stok' => 28,
                'gambar' => 'produk/bolu-kukus-coklat.jpg',
            ],
            [
                'category_id' => $categoryIds['Bolu'],
                'nama_produk' => 'Bolu Marmer',
                'deskripsi' => 'Bolu marmer klasik dengan tekstur lembut dan harum.',
                'harga' => 6000,
                'stok' => 25,
                'gambar' => 'produk/bolu-marmer.jpg',
            ],
            [
                'category_id' => $categoryIds['Bolu'],
                'nama_produk' => 'Bolu Gulung Pandan',
                'deskripsi' => 'Bolu gulung pandan dengan isian krim manis.',
                'harga' => 12000,
                'stok' => 15,
                'gambar' => 'produk/bolu-gulung-pandan.jpg',
            ],
            [
                'category_id' => $categoryIds['Kue Basah'],
                'nama_produk' => 'Kue Cubit Coklat',
                'deskripsi' => 'Kue cubit lembut dengan topping meses coklat.',
                'harga' => 5000,
                'stok' => 30,
                'gambar' => 'produk/kue-cubit-coklat.jpg',
            ],
            [
                'category_id' => $categoryIds['Kue Basah'],
                'nama_produk' => 'Dadar Gulung',
                'deskripsi' => 'Dadar gulung isi kelapa gula merah yang manis.',
                'harga' => 4000,
                'stok' => 35,
                'gambar' => 'produk/dadar-gulung.jpg',
            ],
            [
                'category_id' => $categoryIds['Kue Basah'],
                'nama_produk' => 'Kue Lumpur Kentang',
                'deskripsi' => 'Kue lumpur kentang lembut dengan taburan kismis.',
                'harga' => 6000,
                'stok' => 22,
                'gambar' => 'produk/kue-lumpur-kentang.jpg',
            ],
            [
                'category_id' => $categoryIds['Kue'],
                'nama_produk' => 'Brownies Kukus Mini',
                'deskripsi' => 'Brownies kukus ukuran mini dengan rasa coklat pekat.',
                'harga' => 8000,
                'stok' => 26,
                'gambar' => 'produk/brownies-kukus-mini.jpg',
            ],
            [
                'category_id' => $categoryIds['Kue'],
                'nama_produk' => 'Pie Buah Ceria',
                'deskripsi' => 'Pie susu dengan topping buah segar.',
                'harga' => 7000,
                'stok' => 20,
                'gambar' => 'produk/pie-buah-ceria.jpg',
            ],
            [
                'category_id' => $categoryIds['Camilan'],
                'nama_produk' => 'Pastel Mini',
                'deskripsi' => 'Pastel goreng mini isi bihun dan sayuran.',
                'harga' => 4000,
                'stok' => 32,
                'gambar' => 'produk/pastel-mini.jpg',
            ],
            [
                'category_id' => $categoryIds['Camilan'],
                'nama_produk' => 'Risoles Mayo',
                'deskripsi' => 'Risoles isi mayones, telur, dan sosis.',
                'harga' => 5000,
                'stok' => 28,
                'gambar' => 'produk/risoles-mayo.jpg',
            ],
            [
                'category_id' => $categoryIds['Camilan'],
                'nama_produk' => 'Risol Ragout',
                'deskripsi' => 'Risol isi ragout ayam dan sayuran yang gurih.',
                'harga' => 5000,
                'stok' => 24,
                'gambar' => 'produk/risol-ragout.jpg',
            ],
            [
                'category_id' => $categoryIds['Makanan Ringan'],
                'nama_produk' => 'Keripik Kentang Balado',
                'deskripsi' => 'Keripik kentang renyah dengan bumbu balado pedas.',
                'harga' => 12000,
                'stok' => 18,
                'gambar' => 'produk/keripik-kentang-balado.jpg',
            ],
            [
                'category_id' => $categoryIds['Makanan Ringan'],
                'nama_produk' => 'Keripik Pisang Coklat',
                'deskripsi' => 'Keripik pisang manis dengan lapisan coklat.',
                'harga' => 11000,
                'stok' => 20,
                'gambar' => 'produk/keripik-pisang-coklat.jpg',
            ],
            [
                'category_id' => $categoryIds['Frozen Food'],
                'nama_produk' => 'Kentang Goreng Frozen',
                'deskripsi' => 'Kentang goreng beku siap goreng yang renyah.',
                'harga' => 18000,
                'stok' => 16,
                'gambar' => 'produk/kentang-goreng-frozen.jpg',
            ],
            [
                'category_id' => $categoryIds['Minuman'],
                'nama_produk' => 'Jus Stroberi',
                'deskripsi' => 'Jus stroberi segar dengan rasa manis asam.',
                'harga' => 9000,
                'stok' => 20,
                'gambar' => 'produk/jus-stroberi.jpg',
            ],
        ];

        Product::insert($products);
    }
}