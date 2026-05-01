<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\MotorProfile;
use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Admin
        $admin = User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@bengkel.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Buat Customer Contoh
        $customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // 3. Seed Services
        $services = [
            ['nama_layanan' => 'Servis Rutin', 'deskripsi' => 'Pengecekan standar, cleaning, dan penyetelan.', 'harga' => 50000],
            ['nama_layanan' => 'Ganti Oli', 'deskripsi' => 'Ganti oli mesin dan oli gear dengan oli berkualitas.', 'harga' => 45000],
            ['nama_layanan' => 'Servis Besar', 'deskripsi' => 'Pembersihan kerak mesin, penyetelan klep, dan overhaul.', 'harga' => 150000],
            ['nama_layanan' => 'Ganti Ban', 'deskripsi' => 'Penggantian ban dalam dan luar.', 'harga' => 80000],
            ['nama_layanan' => 'Tune Up', 'deskripsi' => 'Penyetelan karburator, busi, dan sistem bahan bakar.', 'harga' => 75000],
            ['nama_layanan' => 'Cuci Motor', 'deskripsi' => 'Cuci luar dan dalam dengan detail.', 'harga' => 25000],
        ];
        Service::insert($services);

        // 4. Seed Motor Profiles untuk Customer
        $motors = [
            ['user_id' => $customer->id, 'merk_motor' => 'Honda Vario 150', 'tipe_motor' => 'CBS', 'nomor_plat' => 'B 1234 ABC', 'tahun' => 2022, 'catatan' => 'Servis terakhir bulan lalu'],
            ['user_id' => $customer->id, 'merk_motor' => 'Yamaha NMAX', 'tipe_motor' => 'Connected', 'nomor_plat' => 'B 5678 DEF', 'tahun' => 2023, 'catatan' => 'Ban belakang mulai aus'],
        ];
        MotorProfile::insert($motors);

        // 5. Seed Bookings Contoh
        $serviceIds = Service::pluck('id')->toArray();
        
        $bookings = [
            [
                'user_id' => $customer->id,
                'service_id' => $serviceIds[0],
                'merk_motor' => 'Honda Vario 150',
                'nomor_plat' => 'B 1234 ABC',
                'tgl_servis' => Carbon::today()->subDays(5),
                'keluhan' => 'Motor terasa berat saat akselerasi',
                'status' => 'selesai',
            ],
            [
                'user_id' => $customer->id,
                'service_id' => $serviceIds[1],
                'merk_motor' => 'Yamaha NMAX',
                'nomor_plat' => 'B 5678 DEF',
                'tgl_servis' => Carbon::today()->addDays(2),
                'keluhan' => 'Oli sudah habis, butuh ganti oli',
                'status' => 'pending',
            ],
            [
                'user_id' => $admin->id,
                'service_id' => $serviceIds[2],
                'merk_motor' => 'Honda PCX 160',
                'nomor_plat' => 'B 9012 GHI',
                'tgl_servis' => Carbon::today(),
                'keluhan' => 'Mesin agak kasar, butuh servis besar',
                'status' => 'proses',
            ],
        ];
        Booking::insert($bookings);

        $this->command->info('Database seeded successfully!');
        $this->command->table(['Email', 'Password', 'Role'], [
            ['admin@bengkel.com', 'password', 'admin'],
            ['budi@example.com', 'password', 'customer'],
        ]);
    }
}
