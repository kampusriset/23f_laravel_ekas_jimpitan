<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmbilJimpit extends Model
{
    protected $table = 'ambil_jimpit';
    protected $primaryKey = 'id_ambil';
    public $timestamps = false;

    protected $fillable = [
        'petugas_id',
        'tanggal_ambil',
        'pemilik_rumah',
        'nominal',
        'jenis_satuan'
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id', 'id_petugas');
    }
}

