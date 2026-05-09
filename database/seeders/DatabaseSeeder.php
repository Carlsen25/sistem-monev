<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('users')->truncate();
        DB::table('kegiatans')->truncate();
        DB::table('evaluasis')->truncate();
        DB::table('progres_logs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        // 1. USERS
        DB::table('users')->insert([
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso',
                'username' => 'panitia',
                'password' => Hash::make('panitia123'),
                'role' => 'panitia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Hendra Wijaya',
                'username' => 'pimpinan',
                'password' => Hash::make('pimpinan123'),
                'role' => 'pimpinan',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // 2. KEGIATANS
        DB::table('kegiatans')->insert([
            [
                'nama' => 'Rapat Koordinasi Tahunan',
                'tanggal_mulai' => '2024-01-15',
                'tanggal_selesai' => '2024-01-17',
                'pic' => 'Budi Santoso',
                'lokasi' => 'Gedung Serbaguna',
                'deskripsi' => 'Rapat koordinasi tahunan seluruh divisi',
                'status' => 'Selesai',
                'progres' => 100,
                'jobdesc' => json_encode([['label' => 'Persiapan ruangan', 'done' => true], ['label' => 'Koordinasi peserta', 'done' => true]]),
                'catatan' => null,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pelatihan Digital Marketing',
                'tanggal_mulai' => '2024-02-10',
                'tanggal_selesai' => '2024-02-12',
                'pic' => 'Budi Santoso',
                'lokasi' => 'Online Zoom',
                'deskripsi' => 'Pelatihan digital marketing untuk UMKM',
                'status' => 'Berlangsung',
                'progres' => 65,
                'jobdesc' => json_encode([['label' => 'Pendaftaran peserta', 'done' => true], ['label' => 'Persiapan materi', 'done' => false]]),
                'catatan' => null,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Bakti Sosial',
                'tanggal_mulai' => '2024-03-01',
                'tanggal_selesai' => '2024-03-05',
                'pic' => 'Budi Santoso',
                'lokasi' => 'Desa Sukamakmur',
                'deskripsi' => 'Kegiatan bakti sosial',
                'status' => 'Perencanaan',
                'progres' => 25,
                'jobdesc' => json_encode([['label' => 'Survey lokasi', 'done' => true], ['label' => 'Koordinasi relawan', 'done' => false]]),
                'catatan' => null,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // 3. EVALUASI
        DB::table('evaluasis')->insert([
            'kegiatan_id' => 1,
            'nilai' => json_encode([5, 4, 4, 5, 4]),
            'catatan' => 'Kegiatan berjalan dengan lancar.',
            'penilai' => 'Dr. Hendra Wijaya',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}