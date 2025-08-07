<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Tambah Rekap Jimpitan Harian</h2>

    <form method="POST" action="{{ route('rekap.store') }}">
        @csrf

        <div class="mb-4">
            <label for="nominal">Total Nominal Hari Ini</label>
            <input type="number" name="nominal" min="1" required class="w-full">
        </div>

        <x-primary-button>Simpan Rekap</x-primary-button>
    </form>
</x-app-layout>
