<x-app-layout>
    <div class="mb-4">
        <h2 class="text-xl font-semibold mb-4">Daftar Rekap Harian</h2>
        <a href="{{ route('rekap.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 mr-2">Tambah Daftar Rekap</a>
        <a href="{{ route('rekap.chart') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Lihat Grafik Rekap</a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 text-green-700 bg-green-100 border border-green-300 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Tanggal</th>
                    <th class="border border-gray-300 px-4 py-2">Nama Petugas</th>
                    <th class="border border-gray-300 px-4 py-2">Jenis</th>
                    <th class="border border-gray-300 px-4 py-2">Beras (Kg)</th>
                    <th class="border border-gray-300 px-4 py-2">Uang (Rp)</th>
                    <th class="border border-gray-300 px-4 py-2">Keterangan</th>
                    <th class="border border-gray-300 px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekaps as $rekap)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ \Carbon\Carbon::parse($rekap->tanggal_rekap)->format('d/m/Y') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ $rekap->petugas->nama_lengkap ?? 'Tidak ditemukan' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if($rekap->jenis_transaksi == 'pemasukan')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Pemasukan</span>
                            @elseif($rekap->jenis_transaksi == 'pengeluaran')
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Pengeluaran</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">-</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ $rekap->beras ?? 0 }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ number_format($rekap->uang ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ $rekap->keterangan ?? '-' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center space-x-2">
                            <a href="{{ route('rekap.edit', $rekap->id_rekap) }}"
                               class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('rekap.destroy', $rekap->id_rekap) }}"
                                  method="POST" class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data rekap</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Summary Section -->
    @if($rekaps->count() > 0)
        <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-green-100 p-4 rounded-lg">
                <h3 class="text-green-800 font-semibold">Total Pemasukan Uang</h3>
                <p class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($rekaps->sum('total_uang'), 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-yellow-100 p-4 rounded-lg">
                <h3 class="text-yellow-800 font-semibold">Total Pemasukan Beras</h3>
                <p class="text-2xl font-bold text-yellow-600">
                    {{ $rekaps->sum('total_beras') }} Kg
                </p>
            </div>
            <div class="bg-red-100 p-4 rounded-lg">
                <h3 class="text-red-800 font-semibold">Total Pengeluaran Uang</h3>
                <p class="text-2xl font-bold text-red-600">
                    Rp {{ number_format($rekaps->sum('pengeluaran_uang'), 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-orange-100 p-4 rounded-lg">
                <h3 class="text-orange-800 font-semibold">Total Pengeluaran Beras</h3>
                <p class="text-2xl font-bold text-orange-600">
                    {{ $rekaps->sum('pengeluaran_beras') }} Kg
                </p>
            </div>
        </div>
    @endif
</x-app-layout>
