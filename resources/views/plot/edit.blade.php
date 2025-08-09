<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Edit Jadwal Plot Jimpitan</h2>

    <form method="POST" action="{{ route('plot.update', $data->id_plot) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Nama Petugas</label>
            <select name="petugas_id" class="w-full" required>
                @foreach($petugas as $p)
                    <option value="{{ $p->id_petugas }}" {{ $p->id_petugas == $data->petugas_id ? 'selected' : '' }}>
                        {{ $p->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="nama_hari">Hari</label>
            <select name="nama_hari" class="w-full" value="{{ $data->nama_hari }}" required>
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
            <label>Sebagai Ketua</label>
            <select name="is_leader" class="w-full">
                <option value="1" {{ $data->is_leader == 1 ? 'selected' : '' }}>Ya</option>
                <option value="0" {{ $data->is_leader == 0 ? 'selected' : '' }}>Tidak</option>
            </select>
        </div>

        <x-primary-button>Update</x-primary-button>
    </form>
</x-app-layout>
