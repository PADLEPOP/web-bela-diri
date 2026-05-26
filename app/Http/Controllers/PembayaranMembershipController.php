<?php

namespace App\Http\Controllers;

use App\Models\PembayaranMembership;
use App\Models\JenisBeladiri;
use App\Models\JadwalKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranMembershipController extends Controller
{
    
    
    public function store(Request $request)
    {
        $user = Auth::user();

        PembayaranMembership::create([
            'nama' => $user->name,
            'nama_akun' => $user->email,
            'jenis_beladiri' => $request->input('jenis_beladiri'),
            'biaya' => $request->input('biaya'),
        ]);

        return redirect()->route('idcard')->with('success', 'Pembayaran berhasil');
    }
    public function showIDCard()
    {
        $user = Auth::user();
        $pembayaran = PembayaranMembership::where('nama_akun', $user->email)->first();

        return view('idcard', compact('pembayaran'));
    }
    public function index()
{
    $memberships = PembayaranMembership::all();
    return view('dashboard', compact('memberships'));
}
}
