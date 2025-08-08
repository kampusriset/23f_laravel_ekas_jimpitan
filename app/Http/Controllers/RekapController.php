<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekapJimpitHarian;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function index()
    {
        $rekaps = RekapJimpitHarian::where('petugas_id', Auth::id())->latest()->get();
        return view('rekap.index', compact('rekaps'));
    }

    public function create()
    {
        return view('rekap.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_rekap' => 'required|date',
            'beras' => 'nullable|integer|min:0',
            'uang' => 'nullable|integer|min:0',
        ]);

        RekapJimpitHarian::create([
            'petugas_id' => Auth::id(),
            'tanggal_rekap' => $request->tanggal_rekap,
            'nominal' => ($request->beras ?? 0) + ($request->uang ?? 0),
            'beras' => $request->beras,
            'uang' => $request->uang,
        ]);

        return redirect()->route('rekap.index')->with('success', 'Rekap harian berhasil disimpan!');
    }

    public function edit($id)
    {
        $rekap = RekapJimpitHarian::findOrFail($id);
        return view('rekap.edit', compact('rekap'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_rekap' => 'required|date',
            'beras' => 'nullable|integer|min:0',
            'uang' => 'nullable|integer|min:0',
        ]);

        $rekap = RekapJimpitHarian::findOrFail($id);
        $rekap->update([
            'tanggal_rekap' => $request->tanggal_rekap,
            'beras' => $request->beras,
            'uang' => $request->uang,
            'nominal' => ($request->beras ?? 0) + ($request->uang ?? 0),
        ]);

        return redirect()->route('rekap.index')->with('success', 'Rekap berhasil ditambahkan');
    }

    public function destroy($id)
    {
        RekapJimpitHarian::findOrFail($id)->delete();
        return redirect()->route('rekap.index')->with('success', 'Data rekap berhasil dihapus');
    }
}

