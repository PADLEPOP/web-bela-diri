<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranMembership extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_membership';

    protected $fillable = [
        'nama',
        'nama_akun',
        'jenis_beladiri',
        'biaya',
    ];

    public function jenisBeladiri()
    {
        return $this->belongsTo(JenisBeladiri::class, 'jenis_beladiri', 'nama_kelas');
    }
}
