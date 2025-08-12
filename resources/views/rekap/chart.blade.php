<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Grafik Rekap Jimpitan</h2>

    <form method="GET" action="{{ route('rekap.chart') }}" class="mb-4 flex gap-2">
        <input type="date" name="start_date" value="{{ $startDate }}" class="border p-2 rounded">
        <input type="date" name="end_date" value="{{ $endDate }}" class="border p-2 rounded">
        <x-primary-button>Filter</x-primary-button>
    </form>



    <div style="position: relative; height: 400px; width: 100%;">
        <canvas id="rekapChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>


        const ctx = document.getElementById('rekapChart').getContext('2d');

        // Cek apakah Chart.js berhasil dimuat
        if (typeof Chart === 'undefined') {
            console.error('Chart.js tidak berhasil dimuat');
            document.getElementById('rekapChart').parentElement.innerHTML = '<p class="text-red-500">Error: Chart.js tidak dapat dimuat</p>';
        } else {
            try {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($labels),
                        datasets: [
                            {
                                label: 'Pemasukan Uang (Rp)',
                                data: @json($pemasukanUang),
                                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Pemasukan Beras (Kg)',
                                data: @json($pemasukanBeras),
                                backgroundColor: 'rgba(255, 206, 86, 0.6)',
                                borderColor: 'rgba(255, 206, 86, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Pengeluaran Uang (Rp)',
                                data: @json($pengeluaranUang),
                                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                                borderColor: 'rgba(255, 99, 132, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Pengeluaran Beras (Kg)',
                                data: @json($pengeluaranBeras),
                                backgroundColor: 'rgba(153, 102, 255, 0.6)',
                                borderColor: 'rgba(153, 102, 255, 1)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' },
                            title: { display: true, text: 'Grafik Rekap Jimpitan' }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return new Intl.NumberFormat('id-ID').format(value);
                                    }
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        }
                    }
                });
                console.log('Chart berhasil dibuat');
            } catch (error) {
                console.error('Error membuat chart:', error);
                document.getElementById('rekapChart').parentElement.innerHTML = '<p class="text-red-500">Error: ' + error.message + '</p>';
            }
        }
    </script>
</x-app-layout>
