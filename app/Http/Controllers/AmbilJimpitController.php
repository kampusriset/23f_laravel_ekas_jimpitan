<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AmbilJimpit;
use Illuminate\Support\Facades\Auth;

class AmbilJimpitController extends Controller
{
    public function index()
    {
        $data = AmbilJimpit::where('petugas_id', Auth::id())->latest()->get();
        return view('ambil.index', compact('data'));
    }

    public function create()
    {
        return view('ambil.create');
    }

    public function store(Request $request)
    {
        

        $request->validate([
            'pemilik_rumah' => 'required|string',
            'nominal' => 'required|integer|min:1',
            'jenis_satuan' => 'required|in:beras,uang',
        ]);

        AmbilJimpit::create([
            'petugas_id' => Auth::id(),
            'tanggal_ambil' => now(),
            'pemilik_rumah' => $request->pemilik_rumah,
            'nominal' => $request->nominal,
            'jenis_satuan' => $request->jenis_satuan,
        ]);

        return redirect()->route('ambil.index')->with('success', 'Setoran berhasil dicatat!');
    }

    public function edit($id)
    {
        $data = AmbilJimpit::findOrFail($id);
        return view('ambil.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pemilik_rumah' => 'required|string',
            'nominal' => 'required|integer|min:1',
            'jenis_satuan' => 'required|in:beras,uang',
        ]);

        $data = AmbilJimpit::findOrFail($id);
        $data->update([
            'pemilik_rumah' => $request->pemilik_rumah,
            'nominal' => $request->nominal,
            'jenis_satuan' => $request->jenis_satuan,
        ]);

        return redirect()->route('ambil.index')->with('success', 'Data berhasil di-Update!');

    }

    public function destroy($id)
    {
        $data = AmbilJimpit::findOrFail($id);
        $data->delete();

        return redirect()->route('ambil.index')->with('success', 'Data berhasil di-Hapus!');
    }


}
