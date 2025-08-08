<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\Auth;

class PengeluaranController extends Controller
{
    //
    public function index()
    {
        $data = Pengeluaran::with('petugas')->latest()->get();
        return view('pengeluaran.index', compact('data'));
    }

    public function create()
    {
        return view('pengeluaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pengeluaran' => 'required|date',
            'kategori' => 'required|string',
            'jumlah' => 'nullable|integer|min:0',
            'satuan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        Pengeluaran::create([
            'petugas_id' => Auth::id(),
            'tanggal_pengeluaran' => $request->tanggal_pengeluaran,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil tercatat');
    }


}
