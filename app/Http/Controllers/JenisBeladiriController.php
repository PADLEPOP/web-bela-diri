<?php

namespace App\Http\Controllers;

use App\Models\JadwalKelas;
use App\Models\JenisBeladiri;
use Illuminate\Http\Request;

class JenisBeladiriController extends Controller
{
    
    public function showKarate()
    {
        $karate = JenisBeladiri::where('nama_kelas', 'Karate')->first();
        $jadwalKelasKarate = JadwalKelas::where('nama_kelas', 'Karate')->where('hari', 'Senin')->get();

        return view('karate', compact('karate', 'jadwalKelasKarate'));
    }

    public function showTaekwondo()
    {
        $taekwondo = JenisBeladiri::where('nama_kelas', 'Taekwondo')->first();
        $jadwalKelasTaekwondo = JadwalKelas::where('nama_kelas', 'Taekwondo')->where('hari', 'Selasa')->get();

        return view('taekwondo', compact('taekwondo','jadwalKelasTaekwondo'));
    }
    public function showJudo()
    {
        $judo = JenisBeladiri::where('nama_kelas', 'Judo')->first();
        $jadwalKelasJudo = JadwalKelas::where('nama_kelas', 'Judo')->where('hari', 'Rabu')->get();

        return view('judo', compact('judo','jadwalKelasJudo'));
    }
    public function showMuay_Thai()
    {
        $MuayThai = JenisBeladiri::where('nama_kelas', 'Muay Thai')->first();
        $jadwalKelasMuayThai = JadwalKelas::where('nama_kelas', 'Muay Thai')->where('hari', 'Kamis')->get();

        return view('muaythai', compact('MuayThai','jadwalKelasMuayThai'));
    }
    public function showKrav_Maga()
    {
        $Kravmaga = JenisBeladiri::where('nama_kelas', 'Krav Maga')->first();
        $jadwalKelasKravMaga = JadwalKelas::where('nama_kelas', 'Krav Maga')->where('hari', 'Jumat')->get();

        return view('kravmaga', compact('Kravmaga','jadwalKelasKravMaga'));
    }
    public function showWing_Chun()
    {
        $Wingchun = JenisBeladiri::where('nama_kelas', 'Wing Chun')->first();
        $jadwalKelasWingChun = JadwalKelas::where('nama_kelas', 'Wing Chun')->where('hari', 'Sabtu')->get();

        return view('Wing_Chun', compact('Wingchun','jadwalKelasWingChun'));
    }
    public function showSilat()
    {
        $silat = JenisBeladiri::where('nama_kelas', 'Silat')->first();
        $jadwalKelasSilat = JadwalKelas::where('nama_kelas', 'Silat')->where('hari', 'Minggu')->get();

        return view('Silat', compact('silat','jadwalKelasSilat'));
    }
    public function showBoxing()
    {
        $Boxing = JenisBeladiri::where('nama_kelas', 'Boxing')->first();
        $jadwalKelasBoxing = JadwalKelas::where('nama_kelas', 'Boxing (Tinju)')->where('hari', 'Minggu')->get();

        return view('Boxing', compact('Boxing','jadwalKelasBoxing'));
    }
    
}
