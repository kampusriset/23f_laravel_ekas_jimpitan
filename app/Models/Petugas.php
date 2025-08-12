<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Petugas extends Authenticatable
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    public $timestamps = true;

    protected $fillable = [
        'username', 'password', 'is_active', 'nama_lengkap', 'gender'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function plots()
    {
        return $this->hasMany(PlotJimpit::class, 'petugas_id');
    }

    public function ambilJimpit()
    {
        return $this->hasMany(AmbilJimpit::class, 'petugas_id');
    }

    public function rekapJimpit()
    {
        return $this->hasMany(RekapJimpitHarian::class, 'petugas_id');
    }
}
