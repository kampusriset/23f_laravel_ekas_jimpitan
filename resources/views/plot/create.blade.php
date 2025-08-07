<x-app-layout>
    <h2 class="text-xl font-semibold mb-4">Tambah Plot Jimpitan</h2>

    <form method="POST" action="{{ route('plot.store') }}">
        @csrf

        <div class="mb-4">
            <label for="petugas_id">Pilih Petugas</label>
            <select name="petugas_id" class="w-full" required>
                @foreach ($petugas as $p)
                    <option value="{{ $p->id_petugas }}">{{ $p->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="nama_hari">Hari</label>
            <select name="nama_hari" class="w-full" required>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="is_leader">Sebagai Ketua?</label>
            <select name="is_leader" class="w-full">
                <option value="0">Tidak</option>
                <option value="1">Ya</option>
            </select>
        </div>

        <x-primary-button>Tambah Jadwal</x-primary-button>
    </form>
</x-app-layout>
