<x-app-layout>
    <div class="mb-4">
        <h2 class="text-xl font-semibold mb-4">Daftar Plot Jimpitan</h2>
        <a href="{{ route('plot.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Jadwal</a>
    </div>

    @if (session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif



    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="border px-2 py-1">Nama Petugas</th>
                <th class="border px-2 py-1">Hari</th>
                <th class="border px-2 py-1">Ketua</th>
                <th class="border px-2 py-1">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($plots as $plot)
                <tr>
                    <td align="center" class="border px-2 py-1">{{ $plot->petugas->nama_lengkap }}</td>
                    <td align="center" class="border px-2 py-1">{{ $plot->nama_hari }}</td>
                    <td align="center" class="border px-2 py-1">{{ $plot->is_leader == '1' ? 'Ya' : 'Tidak' }}</td>
                     <td class="border px-2 py-1 text-center">
                        <a href="{{ route('plot.edit', $plot->id_plot) }}" class="text-blue-500 hover:underline">Edit</a>
                        <form action="{{ route('plot.destroy', $plot->id_plot) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
