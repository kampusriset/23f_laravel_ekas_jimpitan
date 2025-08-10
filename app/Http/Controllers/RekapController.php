<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekapJimpitHarian;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function index()
    {
        $rekaps = RekapJimpitHarian::with('petugas')->latest()->get();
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
            'jenis_transaksi' => 'required|in:pemasukan,pengeluaran',
            'beras' => 'nullable|numeric|min:0',
            'uang' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if (!$request->beras && !$request->uang) {
            return back()->withErrors(['error' => 'Minimal salah satu dari Jumlah Beras atau Jumlah Uang harus diisi!'])->withInput();
        }

        $berasValue = $request->beras ?? 0;
        $uangValue = $request->uang ?? 0;

        if ($request->jenis_transaksi === 'pemasukan') {
            $data = [
                'petugas_id' => Auth::id(),
                'tanggal_rekap' => $request->tanggal_rekap,
                'nominal' => $berasValue + $uangValue,
                'beras' => $berasValue,
                'uang' => $uangValue,
                'total_uang' => $uangValue,
                'total_beras' => $berasValue,
                'pengeluaran_uang' => 0,
                'pengeluaran_beras' => 0,
                'keterangan' => $request->keterangan,
            ];
        } else {
            $data = [
                'petugas_id' => Auth::id(),
                'tanggal_rekap' => $request->tanggal_rekap,
                'nominal' => $berasValue + $uangValue,
                'beras' => $berasValue,
                'uang' => $uangValue,
                'total_uang' => 0,
                'total_beras' => 0,
                'pengeluaran_uang' => $uangValue,
                'pengeluaran_beras' => $berasValue,
                'keterangan' => $request->keterangan,
            ];
        }

        RekapJimpitHarian::create($data);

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
            'jenis_transaksi' => 'required|in:pemasukan,pengeluaran',
            'beras' => 'nullable|numeric|min:0',
            'uang' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if (!$request->beras && !$request->uang) {
            return back()->withErrors(['error' => 'Minimal salah satu dari Jumlah Beras atau Jumlah Uang harus diisi!'])->withInput();
        }

        $rekap = RekapJimpitHarian::findOrFail($id);

        $berasValue = $request->beras ?? 0;
        $uangValue = $request->uang ?? 0;

        if ($request->jenis_transaksi === 'pemasukan') {
            $updateData = [
                'tanggal_rekap' => $request->tanggal_rekap,
                'beras' => $berasValue,
                'uang' => $uangValue,
                'nominal' => $berasValue + $uangValue,
                'total_uang' => $uangValue,
                'total_beras' => $berasValue,
                'pengeluaran_uang' => 0,
                'pengeluaran_beras' => 0,
                'keterangan' => $request->keterangan,
            ];
        } else {
            $updateData = [
                'tanggal_rekap' => $request->tanggal_rekap,
                'beras' => $berasValue,
                'uang' => $uangValue,
                'nominal' => $berasValue + $uangValue,
                'total_uang' => 0,
                'total_beras' => 0,
                'pengeluaran_uang' => $uangValue,
                'pengeluaran_beras' => $berasValue,
                'keterangan' => $request->keterangan,
            ];
        }

        $rekap->update($updateData);

        return redirect()->route('rekap.index')->with('success', 'Rekap berhasil diupdate');
    }

    public function destroy($id)
    {
        RekapJimpitHarian::findOrFail($id)->delete();
        return redirect()->route('rekap.index')->with('success', 'Data rekap berhasil dihapus');
    }

    public function chart(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = RekapJimpitHarian::query();

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_rekap', [$startDate, $endDate]);
        }

        $rekaps = $query->orderBy('tanggal_rekap')->get();

        if ($rekaps->isEmpty()) {
            $labels = ['01/01/2025'];
            $pemasukanUang = [0];
            $pemasukanBeras = [0];
            $pengeluaranUang = [0];
            $pengeluaranBeras = [0];
        } else {
            $labels = $rekaps->pluck('tanggal_rekap')->map(function ($date) {
                return \Carbon\Carbon::parse($date)->format('d/m/Y');
            })->toArray();

            $pemasukanUang = $rekaps->pluck('total_uang')->map(fn($v) => (int) ($v ?? 0))->toArray();
            $pemasukanBeras = $rekaps->pluck('total_beras')->map(fn($v) => (int) ($v ?? 0))->toArray();
            $pengeluaranUang = $rekaps->pluck('pengeluaran_uang')->map(fn($v) => (int) ($v ?? 0))->toArray();
            $pengeluaranBeras = $rekaps->pluck('pengeluaran_beras')->map(fn($v) => (int) ($v ?? 0))->toArray();
        }

        return view('rekap.chart', compact(
            'labels',
            'pemasukanUang',
            'pemasukanBeras',
            'pengeluaranUang',
            'pengeluaranBeras',
            'startDate',
            'endDate'
        ));
    }
}
