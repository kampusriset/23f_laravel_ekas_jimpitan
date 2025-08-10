<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Catat Pengeluaran</h2>

    <form method="POST" action="{{ route('pengeluaran.store') }}">
        @csrf

        <div class="mb-4">
            <label>Tanggal Pengeluaran</label>
            <input type="date" name="tanggal_pengeluaran" required class="w-full">
        </div>

        <div class="mb-4">
            <label>Kategori</label>
            <select name="kategori" required class="w-full">
                <option value="Beras">Beras</option>
                <option value="Uang">Uang</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Jumlah (opsional)</label>
            <input type="number" name="jumlah" class="w-full" min="0">
        </div>

        {{-- <div class="mb-4">
            <label>Satuan (Kg / Rp)</label>
            <input type="text" name="satuan" class="w-full">
        </div> --}}

        <div class="mb-4">
            <label>Keterangan</label>
            <textarea name="keterangan" class="w-full"></textarea>
        </div>

        <x-primary-button>Simpan</x-primary-button>
    </form>
</x-app-layout>
