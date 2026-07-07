<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Saldo</p>
                    <p class="text-2xl font-bold {{ $balance >= 0 ? 'text-primary-600' : 'text-expense' }}">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                {{-- Grafik Tren --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Tren 6 Bulan</h3>
                    <canvas id="trendChart" height="200"></canvas>
                </div>

                {{-- Breakdown Kategori --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Pengeluaran per Kategori</h3>
                    @forelse ($categoryBreakdown as $item)
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm">{{ $item['name'] }}</span>
                            <div class="text-right">
                                <span class="text-sm font-medium">Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-500 ml-2">({{ $item['percentage'] }}%)</span>
                            </div>
                        </div>
                        <div class="w-full bg-warm-200 rounded-full h-2 mb-3">
                            <div class="bg-primary-400 h-2 rounded-full" style="width: {{ $item['percentage'] }}%"></div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada transaksi bulan ini.</p>
                    @endforelse
                </div>
            </div>

            {{-- Transaksi Terbaru --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Transaksi Terbaru</h3>
                @if ($recentTransactions->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada transaksi.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left border-b">
                                    <th class="pb-2">Tanggal</th>
                                    <th class="pb-2">Kategori</th>
                                    <th class="pb-2">Deskripsi</th>
                                    <th class="pb-2 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentTransactions as $t)
                                    <tr class="border-b last:border-0">
                                        <td class="py-2">{{ $t->transaction_date->format('d/m/Y') }}</td>
                                        <td class="py-2">{{ $t->category->name }}</td>
                                        <td class="py-2 text-gray-500">{{ $t->description ?? '-' }}</td>
                                        <td class="py-2 text-right {{ $t->type === 'income' ? 'text-income' : 'text-expense' }}">
                                            {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('trendChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($monthlyTrend->pluck('month')),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($monthlyTrend->pluck('income')),
                        backgroundColor: 'rgba(46, 125, 50, 0.6)',
                        borderColor: 'rgb(46, 125, 50)',
                        borderWidth: 1,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($monthlyTrend->pluck('expense')),
                        backgroundColor: 'rgba(198, 40, 40, 0.6)',
                        borderColor: 'rgb(198, 40, 40)',
                        borderWidth: 1,
                    },
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    </script>
    @endpush
</x-app-layout>
