<?php

namespace App\Http\Controllers;

use App\Models\JadwalKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PembayaranMembership;

class AdminController extends Controller
{
    public function TampilkanAdmin()
    {
        return view('admin.login');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('admin.login')->with('error', 'Silahkan Login Dahulu');
    
        // return back()->withErrors([
        //     'email' => 'The provided credentials do not match our records.',
        // ]);
    }
    

    public function dashboard()
    {
        $user = Auth::guard('admin')->user();
    $memberships = PembayaranMembership::all();
    $jadwalKelas = JadwalKelas::all(); // Ambil semua jadwal kelas

    return view('dashboard', compact('user', 'memberships', 'jadwalKelas'));
    }

    public function updateMembership(Request $request, $id)
    {
        $membership = PembayaranMembership::findOrFail($id);
        $membership->update([
            'jenis_beladiri' => $request->input('jenis_beladiri'),
            'biaya' => $request->input('biaya')
        ]);

        return redirect()->route('dashboard')->with('success', 'Membership updated successfully');
    }
   

    public function deleteMembership($id)
    {
        $membership = PembayaranMembership::findOrFail($id);
        $membership->delete();

        return redirect()->route('dashboard')->with('success', 'Membership deleted successfully');
    }

    
    public function updateJadwal(Request $request, $id)
    {
        $jadwal = JadwalKelas::findOrFail($id);
        $jadwal->update([
            'nama_kelas' => $request->input('nama_kelas'),
            'hari' => $request->input('hari'),
            'jam_mulai' => $request->input('jam_mulai'),
            'jam_selesai' => $request->input('jam_selesai')
        ]);
    
        return redirect()->route('dashboard')->with('success', 'Jadwal kelas berhasil diperbarui.');
    }
    public function destroy($id)
    {
        // Find the schedule by ID and delete it
        $jadwal = JadwalKelas::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('dashboard')->with('success', 'Class schedule deleted successfully.');
    }    

    public function showAddMembershipForm()
{
    return view('admin.add_membership');
}


public function showAddJadwalForm()
{
    return view('admin.add_jadwal');
}

public function addJadwal(Request $request)
{
    $request->validate([
        'nama_kelas' => 'required|string',
        'hari' => 'required|string',
        'jam_mulai' => 'required',
        'jam_selesai' => 'required'
    ]);

    JadwalKelas::create($request->all());

    return redirect()->route('dashboard')->with('success', 'Jadwal kelas added successfully');
}


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
