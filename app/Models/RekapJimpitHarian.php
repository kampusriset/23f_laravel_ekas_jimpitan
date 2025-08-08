<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapJimpitHarian extends Model
{
    protected $table = 'rekap_jimpit_harian';
    protected $primaryKey = 'id_rekap';
    public $timestamps = false;

    protected $fillable = [
        'petugas_id',
        'tanggal_rekap',
        'nominal',
        'beras',
        'uang',
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id', 'id_petugas');
    }
}
