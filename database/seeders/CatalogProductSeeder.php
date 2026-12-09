<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\AdminRekening;
use App\Models\Catalog;
use App\Models\Mitra;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalogs = [];

        foreach (['Kebaya', 'Gaun', 'Jas', 'Setelan Adat'] as $name) {
            $catalogs[$name] = Catalog::firstOrCreate(
                ['name' => $name],
                ['deskripsi' => 'Kategori ' . $name]
            );
        }

        $admin = Admin::query()->first();

        if ($admin) {
            AdminRekening::firstOrCreate(
                ['nomor_rekening' => '1234567890'],
                [
                    'admin_id' => $admin->id,
                    'jenis_rekening' => 'Bank',
                    'rekening_bank' => 'BCA',
                    'atas_nama' => 'Selaras',
                ]
            );
        }

        $mitra = Mitra::query()->first();

        if (!$mitra) {
            return;
        }

        $products = [
            [
                'name' => 'Kebaya Modern',
                'catalog' => 'Kebaya',
                'deskripsi' => 'Kebaya modern untuk acara formal dan wisuda.',
                'gambar' => 'product_images/01JW924241K8X6QG42PNKM6NTN.jpg',
                'stock' => 5,
                'harga' => 250000,
                'sizes' => ['S', 'M', 'L'],
                'colors' => ['Merah', 'Putih'],
            ],
            [
                'name' => 'Kebaya Wisuda',
                'catalog' => 'Kebaya',
                'deskripsi' => 'Kebaya wisuda dengan detail bordir elegan.',
                'gambar' => 'product_images/1746463042_IMG_20250226_022820.jpg',
                'stock' => 4,
                'harga' => 300000,
                'sizes' => ['M', 'L'],
                'colors' => ['Krem'],
            ],
            [
                'name' => 'Gaun Pesta',
                'catalog' => 'Gaun',
                'deskripsi' => 'Gaun pesta panjang untuk acara malam.',
                'gambar' => 'product_images/1746463126_Snapinst.app_313928373_1288920518315700_7387426288519928162_n_1080.jpg',
                'stock' => 3,
                'harga' => 350000,
                'sizes' => ['S', 'M', 'L'],
                'colors' => ['Hitam', 'Gold'],
            ],
            [
                'name' => 'Jas Pengantin',
                'catalog' => 'Jas',
                'deskripsi' => 'Jas pengantin pria dengan potongan slim fit.',
                'gambar' => 'product_images/5phpRYxBR8VbGvojOlGSe7di6EfxzSqXu7mavJTe.jpg',
                'stock' => 3,
                'harga' => 400000,
                'sizes' => ['L', 'XL'],
                'colors' => ['Hitam'],
            ],
            [
                'name' => 'Setelan Adat',
                'catalog' => 'Setelan Adat',
                'deskripsi' => 'Setelan adat lengkap untuk upacara tradisional.',
                'gambar' => 'product_images/llaMn7itXlXOAJxXa2WlRNWuVVjVjZ7GBW5JUVSW.jpg',
                'stock' => 6,
                'harga' => 275000,
                'sizes' => ['M', 'L'],
                'colors' => ['Coklat'],
            ],
        ];

        foreach ($products as $item) {
            $product = Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'mitra_id' => $mitra->id,
                    'catalog_id' => $catalogs[$item['catalog']]->id,
                    'deskripsi' => $item['deskripsi'],
                    'gambar' => $item['gambar'],
                    'available' => 'tersedia',
                    'stock' => $item['stock'],
                    'harga' => $item['harga'],
                ]
            );

            if ($product->wasRecentlyCreated) {
                foreach ($item['sizes'] as $size) {
                    $product->sizes()->create(['size' => $size]);
                }

                foreach ($item['colors'] as $color) {
                    $product->colors()->create(['color' => $color]);
                }
            }
        }
    }
}
