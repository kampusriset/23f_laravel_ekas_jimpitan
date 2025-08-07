<x-app-layout>
    <h2 class="text-xl font-semibold mb-4">Daftar Plot Jimpitan</h2>

    @if (session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th>Nama Petugas</th>
                <th>Hari</th>
                <th>Ketua</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($plots as $plot)
                <tr>
                    <td>{{ $plot->petugas->nama_lengkap }}</td>
                    <td>{{ $plot->nama_hari }}</td>
                    <td>{{ $plot->is_leader == '1' ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
