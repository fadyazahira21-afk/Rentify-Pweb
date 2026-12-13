<?php
 
namespace Database\Seeders;
 
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@rentify.test'], [
            'name'     => 'Admin Rentify',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);
 
        User::updateOrCreate(['email' => 'customer@rentify.test'], [
            'name'     => 'Customer Demo',
            'password' => Hash::make('password123'),
            'role'     => 'customer',
        ]);
 
        // [nama, tarif per hari, stok, kata kunci gambar]
        $data = [
            'Kamera & Fotografi' => [
                [
                    'Kamera Mirrorless',
                    100000,
                    3,
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=600'
                ],
                [
                    'Lensa Zoom 70-200mm',
                    75000,
                    2,
                    'https://th.bing.com/th/id/OIF.aOR0msXOxBHQqGMbEfH2Nw?w=225&h=225&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3'
                ],
            ],

            'Perlengkapan Outdoor' => [
                [
                    'Tenda Camping 4 Orang',
                    50000,
                    5,
                    'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=600'
                ],
                [
                    'Carrier 60L',
                    30000,
                    4,
                    'https://images.unsplash.com/photo-1551632811-561732d1e306?w=600'
                ],
            ],

            'Elektronik' => [
                [
                    'Laptop',
                    150000,
                    2,
                    'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600'
                ],
                [
                    'Proyektor',
                    125000,
                    2,
                    'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=600'
                ],
            ],
        ];
 
        foreach ($data as $namaKategori => $items) {
            $category = Category::firstOrCreate(
                ['name' => $namaKategori],
                ['is_active' => true]
            );
 
            foreach ($items as [$nama, $harga, $stok, $gambar]) {
                Product::updateOrCreate(['name' => $nama], [
                    'category_id'   => $category->id,
                    'description'   => 'Barang sewa ' . $nama . ' dalam kondisi baik.',
                    'image'         => $gambar,
                    'stock'         => $stok,
                    'price_per_day' => $harga,
                    'is_active'     => true,
                ]);
            }
            }
        }
    }

