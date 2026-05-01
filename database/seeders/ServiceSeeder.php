<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::insert([
    ['nama_layanan' => 'Servis Rutin', 'deskripsi' => 'Pengecekan standar dan pembersihan.', 'harga' => 50000],
    ['nama_layanan' => 'Ganti Oli', 'deskripsi' => 'Ganti oli mesin dan gear.', 'harga' => 45000],
    ['nama_layanan' => 'Servis Besar', 'deskripsi' => 'Pembersihan kerak mesin dan penyetelan ulang.', 'harga' => 150000],
]);
    }
}
