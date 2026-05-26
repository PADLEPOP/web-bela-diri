<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKelas extends Model
{
    use HasFactory;
    protected $table = 'jadwal_kelas';

    // Jika tabel memiliki kolom timestamps (created_at, updated_at)
    public $timestamps = true;

    // Definisikan kolom yang bisa diisi (mass assignable)
    protected $fillable = ['nama_kelas', 'hari', 'jam_mulai', 'jam_selesai'];
    
}
