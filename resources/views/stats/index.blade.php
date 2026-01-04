<x-app-layout>
    <div class="p-6 space-y-6 fade-in">
        <h2 class="text-xl font-bold text-slate-900">Analisis Data</h2>
        
        <!-- Gender Distribution -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-card">
            <h3 class="text-sm font-bold text-slate-500 mb-4 uppercase tracking-wider">Komposisi Gender</h3>
            <div class="h-48 relative flex justify-center">
                <canvas id="genderChart"></canvas>
            </div>
            <div class="flex justify-center gap-6 mt-4">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-primary"></div>
                    <span class="text-sm text-slate-600">Putra ({{ $maleCount }})</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-purple-200"></div>
                    <span class="text-sm text-slate-600">Putri ({{ $femaleCount }})</span>
                </div>
            </div>
        </div>

        <!-- Growth Chart -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-card">
            <h3 class="text-sm font-bold text-slate-500 mb-4 uppercase tracking-wider">Pertumbuhan Anggota ({{ date('Y') }})</h3>
            <div class="h-48">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- Unit Distribution -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-card">
            <h3 class="text-sm font-bold text-slate-500 mb-4 uppercase tracking-wider">Distribusi Per Tingkatan</h3>
            <div class="space-y-4">
                @foreach($unitStats as $stat)
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-semibold text-slate-700">{{ $stat['name'] }}</span>
                        <span class="text-sm font-bold text-primary">{{ $stat['count'] }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full transition-all duration-500" style="width: {{ $stat['percentage'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-card">
            <h3 class="text-sm font-bold text-slate-500 mb-4 uppercase tracking-wider">Status Anggota</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-green-50 p-4 rounded-2xl text-center">
                    <h4 class="text-2xl font-bold text-green-600">{{ $statusStats['active'] ?? 0 }}</h4>
                    <p class="text-xs text-green-600 font-medium">Aktif</p>
                </div>
                <div class="bg-slate-50 p-4 rounded-2xl text-center">
                    <h4 class="text-2xl font-bold text-slate-600">{{ $statusStats['inactive'] ?? 0 }}</h4>
                    <p class="text-xs text-slate-500 font-medium">Tidak Aktif</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-2xl text-center">
                    <h4 class="text-2xl font-bold text-blue-600">{{ $statusStats['graduate'] ?? 0 }}</h4>
                    <p class="text-xs text-blue-600 font-medium">Lulus</p>
                </div>
                <div class="bg-red-50 p-4 rounded-2xl text-center">
                    <h4 class="text-2xl font-bold text-red-600">{{ $statusStats['resign'] ?? 0 }}</h4>
                    <p class="text-xs text-red-600 font-medium">Resign</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gender Chart
            const ctxGender = document.getElementById('genderChart').getContext('2d');
            new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: ['Putra', 'Putri'],
                    datasets: [{
                        data: [{{ $maleCount }}, {{ $femaleCount }}],
                        backgroundColor: ['#5d029e', '#f3e8ff'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Growth Chart
            const ctxGrowth = document.getElementById('growthChart').getContext('2d');
            new Chart(ctxGrowth, {
                type: 'line',
                data: {
                    labels: {!! json_encode($growthLabels) !!},
                    datasets: [{
                        label: 'Anggota Baru',
                        data: {!! json_encode($growthData) !!},
                        borderColor: '#5d029e',
                        backgroundColor: 'rgba(93, 2, 158, 0.05)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: '#f3f4f6' }, beginAtZero: true }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
