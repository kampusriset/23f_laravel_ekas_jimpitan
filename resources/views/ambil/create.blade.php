<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Catat Setoran Jimpit Hari Ini</h2>

    <form method="POST" action="{{ route('ambil.store') }}">
        @csrf

        <div class="mb-4">
            <label for="pemilik_rumah">Nama Pemilik Rumah</label>
            <input type="text" name="pemilik_rumah" class="w-full" required>
        </div>

        <div class="mb-4">
            <label for="jenis_satuan">Jenis Satuan</label>
            <select name="jenis_satuan" id="jenis_satuan" class="w-full border-gray-300 rounded-md" onchange="updatePlaceholder()" required>
                <option value="beras">Beras (kg)</option>
                <option value="uang">Uang (Rp)</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="nominal">Nominal</label>
            <input type="number" name="nominal" id="nominal" class="w-full" min="1" placeholder="Masukkan jumlah" required>
        </div>

        <x-primary-button>Simpan</x-primary-button>

        <a href="{{ route('ambil.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-black dark:text-white uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 mt-2">
            Riwayat Setoran
        </a>
    </form>

    <script>
        function updatePlaceholder() {
            const jenis = document.getElementById('jenis_satuan').value;
            const nominalInput = document.getElementById('nominal');
            nominalInput.placeholder = jenis === 'beras' ? 'Contoh: 2 (kg)' : 'Contoh: 5000 (Rp)';
        }
        window.onload = updatePlaceholder;
    </script>
</x-app-layout>
