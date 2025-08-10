<x-app-layout>

    <div class="mb-4">
        <h2 class="text-xl font-bold mb-4">Daftar Pengeluaran</h2>
        <a href="{{ route('pengeluaran.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Pengeluaran</a>
    </div>

    @if (session('success'))
        <div class="text-green-600 mb-4">{{ session('success') }}</div>
    @endif


    <table class="w-full mt-4 border-collapse">
        <thead>
            <tr>
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Kategori</th>
                <th class="border px-2 py-1">Jumlah</th>
                {{-- <th class="border px-2 py-1">Satuan</th> --}}
                <th class="border px-2 py-1">Keterangan</th>
                <th class="border px-2 py-1">Petugas</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td class="text-center border px-2 py-1">{{ \Carbon\Carbon::parse($item->tanggal_pengeluaran)->format('d/m/Y') }}</td>
                    <td class="text-center border px-2 py-1">{{ $item->kategori }}</td>
                    <td class="text-center border px-2 py-1">{{ $item->jumlah ?? 'null' }}</td>
                    {{-- <td class="text-center border px-2 py-1">{{ $item->satuan ?? '-' }}</td> --}}
                    <td class="text-center border px-2 py-1">{{ $item->keterangan ?? '-' }}</td>
                    <td class="text-center border px-2 py-1">{{ $item->petugas->nama_lengkap ?? '-' }}</td>
                    <td class="border px-2 py-1 text-center">
                        <a href="{{ route('pengeluaran.edit', $item->id_pengeluaran) }}" class="text-blue-500 hover:underline">Edit</a>
                            <form action="{{ route('pengeluaran.destroy', $item->id_pengeluaran) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-2">Belum ada data pengeluaran</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
