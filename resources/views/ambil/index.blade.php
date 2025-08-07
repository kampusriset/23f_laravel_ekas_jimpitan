<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Riwayat Setoran Jimpit</h2>




    @if (session('success'))
        <div class="text-green-600 mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Pemilik Rumah</th>
                <th class="border px-2 py-1">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td align="center" class="border px-2 py-1">{{ $item->tanggal_ambil }}</td>
                    <td align="center" class="border px-2 py-1">{{ $item->pemilik_rumah }}</td>
                    <td align="center" class="border px-2 py-1">{{ $item->nominal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-2">Belum ada data setoran</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
