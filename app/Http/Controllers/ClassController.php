<?php

namespace App\Http\Controllers;

use App\Models\JadwalKelas;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        // Ambil data jadwal kelas berdasarkan nama_kelas dan hari
        $jadwalKelasKarate = JadwalKelas::where('nama_kelas', 'Karate')->where('hari', 'Senin')->get();
        $jadwalKelasTaekwondo = JadwalKelas::where('nama_kelas', 'Taekwondo')->where('hari', 'Selasa')->get();
        $jadwalKelasJudo = JadwalKelas::where('nama_kelas', 'Judo')->where('hari', 'Rabu')->get();
        $jadwalKelasMuayThai = JadwalKelas::where('nama_kelas', 'Muay Thai')->where('hari', 'Kamis')->get();
        $jadwalKelasKravMaga = JadwalKelas::where('nama_kelas', 'Krav Maga')->where('hari', 'Jumat')->get();
        $jadwalKelasWingChun = JadwalKelas::where('nama_kelas', 'Wing Chun')->where('hari', 'Sabtu')->get();
        $jadwalKelasSilat = JadwalKelas::where('nama_kelas', 'Silat')->where('hari', 'Minggu')->get();
        $jadwalKelasBoxing = JadwalKelas::where('nama_kelas', 'Boxing (Tinju)')->where('hari', 'Minggu')->get();

        // Kirim data ke view
        return view('class', compact(
            'jadwalKelasKarate', 
            'jadwalKelasTaekwondo',
            'jadwalKelasJudo',
            'jadwalKelasMuayThai',
            'jadwalKelasKravMaga',
            'jadwalKelasWingChun',
            'jadwalKelasSilat',
            'jadwalKelasBoxing'
        ));
    }
    }

