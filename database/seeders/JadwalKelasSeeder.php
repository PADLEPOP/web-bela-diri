<?php

namespace Database\Seeders;

use App\Models\JadwalKelas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalKelasSeeder extends Seeder
{
    public function run()
    {
        $jadwal_kelas = [
            ['nama_kelas' => 'Karate', 'hari' => 'Senin', 'jam_mulai' => '18:00', 'jam_selesai' => '20:00'],
            ['nama_kelas' => 'Taekwondo', 'hari' => 'Selasa', 'jam_mulai' => '18:00', 'jam_selesai' => '20:00'],
            ['nama_kelas' => 'Judo', 'hari' => 'Rabu', 'jam_mulai' => '18:00', 'jam_selesai' => '20:00'],
            ['nama_kelas' => 'Muay Thai', 'hari' => 'Kamis', 'jam_mulai' => '20:00', 'jam_selesai' => '22:00'],
            ['nama_kelas' => 'Krav Maga', 'hari' => 'Jumat', 'jam_mulai' => '20:00', 'jam_selesai' => '22:00'],
            ['nama_kelas' => 'Wing Chun', 'hari' => 'Sabtu', 'jam_mulai' => '10:00', 'jam_selesai' => '12:00'],  
            ['nama_kelas' => 'Silat', 'hari' => 'minggu', 'jam_mulai' => '18:00', 'jam_selesai' => '20:00'],
            ['nama_kelas' => 'Boxing (Tinju)', 'hari' => 'minggu', 'jam_mulai' => '10:00', 'jam_selesai' => '17:00'],
        ];

        foreach ($jadwal_kelas as $jadwal) {
            JadwalKelas::create($jadwal);
        }
    }
}
