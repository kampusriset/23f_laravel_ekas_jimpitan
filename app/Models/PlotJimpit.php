<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlotJimpit extends Model
{
    protected $table = 'plot_jimpit';
    protected $primaryKey = 'id_plot';
    public $timestamps = false;

    protected $fillable = [
        'petugas_id', 'nama_hari', 'is_active', 'is_leader'
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }
}
