<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (!User::where('email', 'admin@cuanin.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@cuanin.com',
                'password' => Hash::make('123456'),
            ]);
        }

        if (!User::where('email', 'superadmin@cuanin.co.id')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'superadmin@cuanin.co.id',
                'password' => Hash::make('jadicuan123'),
                'is_super_admin' => true,
            ]);
        }

        $kategoriList = [
            ['nama' => 'Fashion', 'icon' => 'bi-bag'],
            ['nama' => 'Elektronik', 'icon' => 'bi-cpu'],
            ['nama' => 'Rumah Tangga', 'icon' => 'bi-house-door'],
            ['nama' => 'Gadget', 'icon' => 'bi-phone'],
            ['nama' => 'Kendaraan', 'icon' => 'bi-truck'],
            ['nama' => 'Ibadah', 'icon' => 'bi-star'],
            ['nama' => 'Olahraga', 'icon' => 'bi-bicycle'],
            ['nama' => 'Kecantikan', 'icon' => 'bi-brush'],
            ['nama' => 'Makanan & Minuman', 'icon' => 'bi-cup-straw'],
            ['nama' => 'Perlengkapan Bayi', 'icon' => 'bi-emoji-smile'],
            ['nama' => 'Perawatan Rumah', 'icon' => 'bi-tools'],
            ['nama' => 'Komputer', 'icon' => 'bi-laptop'],
            ['nama' => 'Aksesoris', 'icon' => 'bi-gem'],
            ['nama' => 'Buku', 'icon' => 'bi-book'],
            ['nama' => 'Kesehatan', 'icon' => 'bi-heart-pulse'],
            ['nama' => 'Produk Digital', 'icon' => 'bi-cloud-arrow-down'],
        ];

        foreach ($kategoriList as $k) {
            Kategori::updateOrCreate([
                'slug' => str($k['nama'])->slug(),
            ], [
                'nama' => $k['nama'],
                'icon' => $k['icon'],
            ]);
        }
    }
}
