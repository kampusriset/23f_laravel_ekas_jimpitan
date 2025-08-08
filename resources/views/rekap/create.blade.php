<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Tambah Rekap Jimpitan Harian</h2>

    <form method="POST" action="{{ route('rekap.store') }}">
        @csrf

        <div class="mb-4">
            <label for="tanggal_rekap">Tanggal (Hari/Bulan/Tahun):</label>
            <input type="date" name="tanggal_rekap" class="w-full" required>
        </div>

        <div class="mb-4">
            <label for="beras">Jumlah Beras (Kg) — opsional</label>
            <input type="number" name="beras" class="w-full" min="0">
        </div>

        <div class="mb-4">
            <label for="uang">Jumlah Uang (Rp) — opsional</label>
            <input type="number" name="uang" class="w-full" min="0">
        </div>

        <x-primary-button>Simpan Rekap</x-primary-button>
    </form>

</x-app-layout>
