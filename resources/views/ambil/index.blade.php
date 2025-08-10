<x-app-layout>
    <div class="mb-4">
        <h2 class="text-xl font-bold mb-4">Riwayat Setoran Jimpit</h2>
        <a href="{{ route('ambil.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Setoran</a>
    </div>
    
    @if (session('success'))
        <div class="text-green-600 mb-4">{{ session('success') }}</div>
    @endif



    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Petugas</th>
                <th class="border px-2 py-1">Pemilik Rumah</th>
                <th class="border px-2 py-1">Nominal</th>
                <th class="border px-2 py-1">Jenis</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)

            <tr>
                <td align="center" class="border px-2 py-1">{{ $item->tanggal_ambil }}</td>
                <td align="center" class="border px-2 py-1">{{ $item->petugas->nama_lengkap ?? '-' }}</td>
                <td align="center" class="border px-2 py-1">{{ $item->pemilik_rumah }}</td>
                <td align="center" class="border px-2 py-1">{{ $item->nominal }}</td>
                <td align="center" class="border px-2 py-1">{{ $item->jenis_satuan }}</td>
                <td align="center" class="border px-2 py-1 space-x-1">
                    <a href="{{ route('ambil.edit', $item->id_ambil) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('ambil.destroy', $item->id_ambil) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-2">Belum ada data setoran</td>
            </tr>

            @endforelse
        </tbody>
    </table>

</x-app-layout>
