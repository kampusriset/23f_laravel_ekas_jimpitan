<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Edit Rekap Jimpitan Harian</h2>

    <form method="POST" action="{{ route('rekap.update', $rekap->id_rekap) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="tanggal_rekap" class="block text-sm font-medium text-gray-700">Tanggal (Hari/Bulan/Tahun):</label>
            <input type="date" name="tanggal_rekap"
                   value="{{ \Carbon\Carbon::parse($rekap->tanggal_rekap)->format('Y-m-d') }}"
                   class="w-full border rounded px-3 py-2" required>
            @error('tanggal_rekap')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="jenis_transaksi" class="block text-sm font-medium text-gray-700">Jenis Transaksi:</label>
            <select name="jenis_transaksi" id="jenis_transaksi" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Jenis Transaksi --</option>
                <option value="pemasukan" {{ $rekap->jenis_transaksi == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $rekap->jenis_transaksi == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            @error('jenis_transaksi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="beras" class="block text-sm font-medium text-gray-700">Jumlah Beras (Kg) - Opsional:</label>
            <input type="number" name="beras" value="{{ $rekap->beras }}"
                   class="w-full border rounded px-3 py-2" min="0" step="0.01">
            @error('beras')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="uang" class="block text-sm font-medium text-gray-700">Jumlah Uang (Rp) - Opsional:</label>
            <input type="number" name="uang" value="{{ $rekap->uang }}"
                   class="w-full border rounded px-3 py-2" min="0">
            @error('uang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan (Opsional):</label>
            <textarea name="keterangan" class="w-full border rounded px-3 py-2" rows="3"
                      placeholder="Contoh: Zakat fitrah, Bantuan bencana, dll">{{ $rekap->keterangan }}</textarea>
            @error('keterangan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        @if($errors->has('error'))
            <div class="mb-4 text-red-600">
                {{ $errors->first('error') }}
            </div>
        @endif

        <div class="flex gap-2">
            <x-primary-button>Update Rekap</x-primary-button>
            <a href="{{ route('rekap.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
        </div>
    </form>

    <script>
        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const beras = document.querySelector('input[name="beras"]').value;
            const uang = document.querySelector('input[name="uang"]').value;

            if (!beras && !uang) {
                e.preventDefault();
                alert('Minimal salah satu dari Jumlah Beras atau Jumlah Uang harus diisi!');
                return false;
            }
        });
    </script>
</x-app-layout>
