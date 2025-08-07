<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Daftar Rekap Harian</h2>

    @if (session('success'))
        <div class="text-green-500 mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full">
        <thead>
            <tr>
                <th class="border px-2 py-1">Tanggal</th>
                <th class="border px-2 py-1">Total Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekaps as $rekap)
                <tr>
                    <td class="border px-2 py-1">{{ $rekap->tanggal_rekap }}</td>
                    <td class="border px-2 py-1">{{ $rekap->nominal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
