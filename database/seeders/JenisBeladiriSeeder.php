<?php

namespace Database\Seeders;

use App\Models\JenisBeladiri;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisBeladiriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_kelas' => 'Karate',
                'instruktur' => 'Sensei Faldi',
                'biaya_membership' => 300000,
            ],
            [
                'nama_kelas' => 'Taekwondo',
                'instruktur' => 'Master Fadel',
                'biaya_membership' => 350000,
            ],
            [
                'nama_kelas' => 'Judo',
                'instruktur' => 'Sensei Ciwank',
                'biaya_membership' => 300000,
            ],
            [
                'nama_kelas' => 'Muay Thai',
                'instruktur' => 'Kru Reski',
                'biaya_membership' => 400000,
            ],
            [
                'nama_kelas' => 'Krav Maga',
                'instruktur' => 'Instructor Bayu',
                'biaya_membership' => 450000,
            ],
            [
                'nama_kelas' => 'Wing Chun',
                'instruktur' => 'Sifu Dhimas',
                'biaya_membership' => 350000,
            ],
            [
                'nama_kelas' => 'Silat',
                'instruktur' => 'Guru Dito',
                'biaya_membership' => 300000,
            ],
            [
                'nama_kelas' => 'Boxing',
                'instruktur' => 'Coach Makbul',
                'biaya_membership' => 350000,
            ],
        ];

        // Insert data into database
        foreach ($data as $jenisBeladiri) {
            JenisBeladiri::create($jenisBeladiri);
        }
    }
    }
