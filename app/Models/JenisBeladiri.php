<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBeladiri extends Model
{
    use HasFactory;

    protected $table = 'jenis_beladiri';

    protected $fillable = [
        'nama_kelas',
        'instruktur',
        'biaya_membership',
    ];

    public function pembayaranMemberships()
{
    return $this->hasMany(PembayaranMembership::class, 'jenis_beladiri', 'nama_kelas');
}

}
