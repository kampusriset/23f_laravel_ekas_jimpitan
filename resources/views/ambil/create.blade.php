<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Catat Setoran Jimpit Hari Ini</h2>

    <form method="POST" action="{{ route('ambil.store') }}">
        @csrf

        <div class="mb-4">
            <label for="pemilik_rumah">Nama Pemilik Rumah</label>
            <input type="text" name="pemilik_rumah" class="w-full" required>
        </div>

        <div class="mb-4">
            <label for="nominal">Nominal (dalam satuan beras/koin)</label>
            <input type="number" name="nominal" class="w-full" min="1" required>
        </div>

        <x-primary-button>Simpan</x-primary-button>

        <a href="{{ route('ambil.index') }}"class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-black dark:text-white uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 mt-2">
            Riwayat Setoran
        </a>

    </form>
</x-app-layout>
