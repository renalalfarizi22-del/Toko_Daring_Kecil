<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\AddressCipher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data uji fiktif awal untuk TokoAman.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@tokoaman.local',
                'password_hash' => Hash::make('AdminToko123!'),
                'role' => 'admin',
            ]
        );

        $pelangganA = User::firstOrCreate(
            ['username' => 'pelanggan_a'],
            [
                'email' => 'pelanggan_a@tokoaman.local',
                'password_hash' => Hash::make('Pelanggan123!'),
                'role' => 'customer',
            ]
        );

        $pelangganB = User::firstOrCreate(
            ['username' => 'pelanggan_b'],
            [
                'email' => 'pelanggan_b@tokoaman.local',
                'password_hash' => Hash::make('Pelanggan123!'),
                'role' => 'customer',
            ]
        );

        if (Product::count() === 0) {
            $products = [
                [
                    'name' => 'Kopi Arabika Gayo 250g',
                    'description' => 'Biji kopi sangrai medium asal dataran tinggi Gayo.',
                    'price' => 75000,
                    'stock' => 25,
                ],
                [
                    'name' => 'Teh Hijau Matcha 100g',
                    'description' => 'Bubuk teh hijau murni untuk seduhan hangat atau dingin.',
                    'price' => 95000,
                    'stock' => 15,
                ],
                [
                    'name' => 'Madu Hutan Asli 500ml',
                    'description' => 'Madu murni kemasan botol kaca higienis.',
                    'price' => 120000,
                    'stock' => 12,
                ],
                [
                    'name' => 'Cokelat Hitam Organik 85%',
                    'description' => 'Cokelat batang rendah gula dengan cita rasa kakao pekat.',
                    'price' => 45000,
                    'stock' => 30,
                ],
                [
                    'name' => 'Tumbler Stainless Minimalis',
                    'description' => 'Botol minum insulasi ganda tahan panas dan dingin 500ml.',
                    'price' => 110000,
                    'stock' => 20,
                ],
            ];

            foreach ($products as $item) {
                Product::create($item);
            }
        }

        if (Order::count() === 0) {
            $productIds = Product::orderBy('id')->pluck('id')->all();

            $orders = [
                [
                    'user_id' => $pelangganA->id,
                    'product_id' => $productIds[0],
                    'quantity' => 1,
                    'shipping_address_enc' => AddressCipher::encrypt('Jl. Merdeka No. 10, Jakarta Pusat'),
                    'note' => 'Kirim pada jam kerja.',
                    'status' => 'selesai',
                ],
                [
                    'user_id' => $pelangganA->id,
                    'product_id' => $productIds[1],
                    'quantity' => 2,
                    'shipping_address_enc' => AddressCipher::encrypt('Jl. Merdeka No. 10, Jakarta Pusat'),
                    'note' => 'Mohon tambahkan bubble wrap.',
                    'status' => 'diproses',
                ],
                [
                    'user_id' => $pelangganB->id,
                    'product_id' => $productIds[2],
                    'quantity' => 1,
                    'shipping_address_enc' => AddressCipher::encrypt('Jl. Kenanga No. 45, Bandung'),
                    'note' => 'Titip di pos satpam jika rumah kosong.',
                    'status' => 'baru',
                ],
                [
                    'user_id' => $pelangganA->id,
                    'product_id' => $productIds[3],
                    'quantity' => 3,
                    'shipping_address_enc' => AddressCipher::encrypt('Jl. Merdeka No. 10, Jakarta Pusat'),
                    'note' => 'Simpan di tempat sejuk.',
                    'status' => 'baru',
                ],
                [
                    'user_id' => $pelangganB->id,
                    'product_id' => $productIds[4],
                    'quantity' => 1,
                    'shipping_address_enc' => AddressCipher::encrypt('Jl. Kenanga No. 45, Bandung'),
                    'note' => 'Pesanan uji IDOR milik pelanggan_b.',
                    'status' => 'baru',
                ],
            ];

            foreach ($orders as $order) {
                Order::create($order);
            }
        }
    }
}
