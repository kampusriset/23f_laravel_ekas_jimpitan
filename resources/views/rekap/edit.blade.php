<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Edit Rekap Jimpitan</h2>

    <form method="POST" action="{{ route('rekap.update', $rekap->id_rekap) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="tanggal_rekap">Tanggal</label>
            <input type="date" name="tanggal_rekap" value="{{ \Carbon\Carbon::parse($rekap->tanggal_rekap)->format('Y-m-d') }}" class="w-full" required>
        </div>

        <div class="mb-4">
            <label for="beras">Jumlah Beras (Kg) — opsional</label>
            <input type="number" name="beras" value="{{ $rekap->beras }}" class="w-full">
        </div>

        <div class="mb-4">
            <label for="uang">Jumlah Uang (Rp) — opsional</label>
            <input type="number" name="uang" value="{{ $rekap->uang }}" class="w-full">
        </div>

        <x-primary-button>Simpan Perubahan</x-primary-button>
        <a href="{{ route('rekap.index') }}" class="ml-4 text-gray-600 hover:underline">Batal</a>
    </form>
</x-app-layout>
