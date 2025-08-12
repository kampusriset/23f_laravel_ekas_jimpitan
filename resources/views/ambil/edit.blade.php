<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Edit Setoran Jimpit</h2>

    <form method="POST" action="{{ route('ambil.update', $data->id_ambil) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Pemilik Rumah</label>
            <input type="text" name="pemilik_rumah" value="{{ $data->pemilik_rumah }}" required class="w-full border rounded px-3 py-1">
        </div>

        <div>
            <label class="block">Nominal</label>
            <input type="number" name="nominal" value="{{ $data->nominal }}" required class="w-full border rounded px-3 py-1">
        </div>

        <div>
            <label class="block">Jenis Satuan</label>
            <select name="jenis_satuan" required class="w-full border rounded px-3 py-1">
                <option value="beras" {{ $data->jenis_satuan == 'beras' ? 'selected' : '' }}>Beras</option>
                <option value="uang" {{ $data->jenis_satuan == 'uang' ? 'selected' : '' }}>Uang</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('ambil.index') }}" class="text-gray-600 ml-4">Batal</a>
    </form>
</x-app-layout>
