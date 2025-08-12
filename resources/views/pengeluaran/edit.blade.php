<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Edit Pengeluaran</h2>

    <form method="POST" action="{{ route('pengeluaran.update', $data->id_pengeluaran) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Tanggal Pengeluaran</label>
            <input type="date" name="tanggal_pengeluaran" value="{{ $data->tanggal_pengeluaran }}" required class="w-full">
        </div>

        <div class="mb-4">
            <label>Kategori</label>
            <select name="kategori" required class="w-full">
                <option value="Beras" {{ $data->kategori == 'Beras' ? 'selected' : '' }}>Beras</option>
                <option value="Uang" {{ $data->kategori == 'Uang' ? 'selected' : '' }}>Uang</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Jumlah (opsional)</label>
            <input type="number" name="jumlah" value="{{ $data->jumlah }}" class="w-full" min="0">
        </div>

        {{-- <div class="mb-4">
            <label>Satuan (Kg / Rp)</label>
            <input type="text" name="satuan" value="{{ $data->satuan }}" class="w-full">
        </div> --}}

        <div class="mb-4">
            <label>Keterangan</label>
            <textarea name="keterangan" class="w-full">{{ $data->keterangan }}</textarea>
        </div>

        <x-primary-button>Update</x-primary-button>
    </form>
</x-app-layout>
