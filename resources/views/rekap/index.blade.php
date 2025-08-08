<x-app-layout>
    <h2 class="text-xl font-semibold mb-4">Daftar Rekap Harian</h2>

    @if (session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Nama Petugas</th>
                <th class="border px-2 py-1">Total Beras (Kg)</th>
                <th class="border px-2 py-1">Total Uang (Rp)</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekaps as $rekap)
                <tr>
                    <td class="border px-2 py-1 text-center">{{ \Carbon\Carbon::parse($rekap->tanggal_rekap)->format('d/m/Y') }}</td>
                    <td class="border px-2 py-1 text-center">{{ $rekap->petugas->nama_lengkap ?? 'Tidak ditemukan' }}</td>
                    <td class="border px-2 py-1 text-center">{{ $rekap->beras ?? 'null' }}</td>
                    <td class="border px-2 py-1 text-center">{{ $rekap->uang ?? 'null' }}</td>
                    <td class="border px-2 py-1 text-center space-x-2">
                        <a href="{{ route('rekap.edit', $rekap->id_rekap) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('rekap.destroy', $rekap->id_rekap) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-2">Belum ada data rekap</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
