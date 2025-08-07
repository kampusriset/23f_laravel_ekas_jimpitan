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
            'beras' => 'nullable|integer|min:0',
            'uang' => 'nullable|integer|min:0',
        ]);

        RekapJimpitHarian::create([
            'petugas_id' => Auth::id(),
            'tanggal_rekap' => now(),
            'nominal' => $request->nominal,
        ]);

        return redirect()->route('rekap.index')->with('success', 'Rekap harian berhasil disimpan!');
    }
}

