<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlotJimpit;
use App\Models\Petugas;

class PlotJimpitController extends Controller
{
    public function index()
    {
        $plots = PlotJimpit::with('petugas')->get();
        return view('plot.index', compact('plots'));
    }

    public function create()
    {
        $petugas = Petugas::all();
        return view('plot.create', compact('petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'petugas_id' => 'required|exists:petugas,id_petugas',
            'nama_hari' => 'required|string',
            'is_leader' => 'required|in:0,1',
        ]);

        PlotJimpit::create([
            'petugas_id' => $request->petugas_id,
            'nama_hari' => $request->nama_hari,
            'is_active' => '1',
            'is_leader' => $request->is_leader,
        ]);

        return redirect()->route('plot.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }
}

