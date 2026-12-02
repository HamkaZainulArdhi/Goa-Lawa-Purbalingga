<?php

namespace Modules\Ticketing\Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Ticketing\Enums\ProductType;
use Modules\Ticketing\Models\Product;

class TicketingSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@goalawa.test'],
            [
                'name' => 'Admin Goa Lawa',
                'password' => 'password',
                'role' => UserRole::ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'petugas@goalawa.test'],
            [
                'name' => 'Petugas Goa Lawa',
                'password' => 'password',
                'role' => UserRole::PETUGAS,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $products = [
            [
                'slug' => 'tiket-masuk-dewasa',
                'name' => 'Tiket Masuk Dewasa',
                'type' => ProductType::TICKET,
                'description' => 'Tiket masuk kawasan wisata Goa Lawa untuk pengunjung dewasa.',
                'price' => 25000,
                'terms' => 'Tiket berlaku hanya pada tanggal kunjungan yang dipilih. Satu tiket untuk satu orang dan hanya dapat dipakai sekali.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'tiket-masuk-anak',
                'name' => 'Tiket Masuk Anak',
                'type' => ProductType::TICKET,
                'description' => 'Tiket masuk kawasan wisata Goa Lawa untuk pengunjung anak.',
                'price' => 15000,
                'terms' => 'Tiket berlaku hanya pada tanggal kunjungan yang dipilih. Anak tetap harus didampingi orang dewasa.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'paket-edukasi-goa-lawa',
                'name' => 'Paket Edukasi Goa Lawa',
                'type' => ProductType::PACKAGE,
                'description' => 'Paket kunjungan edukasi dengan pemandu lokal untuk rombongan kecil.',
                'price' => 50000,
                'terms' => 'Paket berlaku untuk satu peserta. Jadwal pemandu mengikuti ketersediaan pada tanggal kunjungan.',
                'sort_order' => 3,
            ],
        ];

        foreach ($products as $product) {
            Product::withTrashed()->firstOrCreate(
                ['slug' => $product['slug']],
                [
                    ...$product,
                    'is_active' => true,
                    'deleted_at' => null,
                ],
            );
        }
    }
}
