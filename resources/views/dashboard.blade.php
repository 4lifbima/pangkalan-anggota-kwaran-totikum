<x-app-layout>
    <div class="p-6 space-y-8 fade-in">
        
        <!-- Stats Grid -->
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2 bg-gradient-to-br from-primary to-[#3a006b] rounded-3xl p-6 text-white shadow-soft relative overflow-hidden">
                <i class="ph ph-users-three absolute -right-4 -bottom-4 text-9xl opacity-10 rotate-12"></i>
                <div class="relative z-10">
                    <p class="text-primary-bg/80 text-sm font-medium mb-1">Total Anggota Terdaftar</p>
                    <h2 class="text-4xl font-bold mb-4">{{ number_format($totalMembers) }}</h2>
                    <div class="flex gap-2">
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1">
                            <i class="ph ph-trend-up"></i> +{{ $growthPercent }}%
                        </span>
                        <span class="bg-white/10 backdrop-blur-sm px-3 py-1 rounded-full text-xs">Bulan ini</span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 p-5 rounded-3xl border border-slate-100">
                <div class="w-10 h-10 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mb-3">
                    <i class="ph ph-check-circle text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">{{ number_format($activeMembers) }}</h3>
                <p class="text-xs text-slate-500 font-medium">Status Aktif</p>
            </div>

            <div class="bg-slate-50 p-5 rounded-3xl border border-slate-100">
                <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center mb-3">
                    <i class="ph ph-warning-circle text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">{{ number_format($inactiveMembers) }}</h3>
                <p class="text-xs text-slate-500 font-medium">Tidak Aktif</p>
            </div>
        </div>

        <!-- Chart Section -->
        <div>
            <div class="flex justify-between items-end mb-4">
                <h3 class="text-lg font-bold text-slate-900">Statistik Gugus Depan</h3>
                <a href="{{ route('stats') }}" class="text-xs font-bold text-primary">Lihat Semua</a>
            </div>
            <div class="bg-white border border-slate-100 shadow-card p-4 rounded-3xl h-64">
                <canvas id="dashboardChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div>
            <h3 class="text-lg font-bold text-slate-900 mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-{{ $activity['color'] }}-100 flex items-center justify-center text-{{ $activity['color'] }}-600 shrink-0">
                        <i class="ph ph-{{ $activity['icon'] }} text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-slate-800">{{ $activity['title'] }}</h4>
                        <p class="text-xs text-slate-500">{{ $activity['description'] }}</p>
                    </div>
                    <span class="text-xs text-slate-400 font-medium">{{ $activity['time'] }}</span>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400">
                    <i class="ph ph-clock text-4xl mb-2"></i>
                    <p class="text-sm">Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('dashboardChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Jumlah Anggota',
                        data: {!! json_encode($chartData) !!},
                        backgroundColor: '#5d029e',
                        borderRadius: 8,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
