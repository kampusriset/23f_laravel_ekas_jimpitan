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
        'total_uang',
        'total_beras',
        'pengeluaran_uang',
        'pengeluaran_beras',
        'keterangan'
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id', 'id_petugas');
    }

    public function getJenisTransaksiAttribute()
    {
        if ($this->total_uang > 0 || $this->total_beras > 0) {
            return 'pemasukan';
        } elseif ($this->pengeluaran_uang > 0 || $this->pengeluaran_beras > 0) {
            return 'pengeluaran';
        }
        return 'tidak diketahui';
    }
}
