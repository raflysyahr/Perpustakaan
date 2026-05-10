{{-- resources/views/admin/users/stats.blade.php --}}
@extends('layouts.app')
@section('title', 'Statistik ' . $user->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Back --}}
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm text-ink-500 hover:text-primary-600 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar User
    </a>

    {{-- User Profile Card --}}
    <div class="bg-gradient-to-br from-ink-900 to-ink-800 rounded-3xl p-6 mb-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-primary-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative flex items-center gap-5">
            <img src="{{ $user->avatar_url }}" class="object-cover w-16 h-16 bg-gradient-to-br from-primary-300 to-primary-600 rounded-2xl flex items-center justify-center text-white font-display text-2xl font-bold shadow-lg"/>

            <div>
                <h1 class="font-display text-2xl font-bold text-white">{{ $user->name }}</h1>
                <p class="text-ink-400 text-sm">{{  '@'.$user->username }} <br/> <small>{{ $user->email }}</small></p>
                <p class="text-ink-500 text-xs mt-1">Bergabung {{ $user->created_at->format('d M Y') }}</p>
            </div>
            <div class="ml-auto">
                <span class="px-2 absolute right-[-40px] py-1.5 flex w-[80px] gap-2 items-center rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                    {{ $user->is_active ? '● Aktif' : '● Nonaktif' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @php
        $userStats = [
            ['label' => 'Total Pinjaman', 'value' => $totalLoans, 'icon' => '📚', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
            ['label' => 'Tepat Waktu', 'value' => $returnedOnTime, 'icon' => '✅', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
            ['label' => 'Keterlambatan', 'value' => $lateReturns, 'icon' => '⚠️', 'color' => 'text-red-600', 'bg' => 'bg-red-50'],
            ['label' => 'Denda Belum Lunas', 'value' => 'Rp '.number_format($totalFinesUnpaid, 0, ',', '.'), 'icon' => '💰', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50'],
        ];
        @endphp
        @foreach($userStats as $i => $stat)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100 hover-lift stagger-{{ $i+1 }}">
            <div class="w-10 h-10 {{ $stat['bg'] }} rounded-xl flex items-center justify-center text-lg mb-3">{{ $stat['icon'] }}</div>
            <div class="font-display text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</div>
            <div class="text-xs text-ink-500 mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Charts --}}
    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-ink-100">
            <h2 class="font-semibold text-ink-900 mb-1">Aktivitas Peminjaman</h2>
            <p class="text-ink-400 text-xs mb-4">6 bulan terakhir</p>
            <canvas id="userActivityChart" height="150" style="width: 100% !important; height:100% !important;"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-ink-100">
            <h2 class="font-semibold text-ink-900 mb-4">Ringkasan Kepatuhan</h2>
            @if($totalLoans > 0)
                @php

                $punctualityPct = round(($returnedOnTime / $completedLoans) * 100);
                $latePct = round((($completedLoans - $returnedOnTime) / $completedLoans) * 100);




                @endphp
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-ink-600">Ketepatan Waktu</span>
                            <span class="font-semibold text-emerald-600">{{ $punctualityPct }}%</span>
                        </div>
                        <div class="h-3 bg-ink-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all" style="width: {{ $punctualityPct }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-ink-600">Keterlambatan</span>
                            <span class="font-semibold text-red-600">{{ $latePct }}%</span>
                        </div>
                        <div class="h-3 bg-ink-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-red-400 to-red-600 rounded-full" style="width: {{ $latePct }}%"></div>
                        </div>
                    </div>
                    <div class="mt-4 p-3 rounded-xl {{ $punctualityPct >= 80 ? 'bg-emerald-50 border border-emerald-100' : ($punctualityPct >= 60 ? 'bg-amber-50 border border-amber-100' : 'bg-red-50 border border-red-100') }}">
                        <p class="text-sm font-medium {{ $punctualityPct >= 80 ? 'text-emerald-700' : ($punctualityPct >= 60 ? 'text-amber-700' : 'text-red-700') }}">
                            {{ $punctualityPct >= 80 ? '⭐ Anggota Terpercaya' : ($punctualityPct >= 60 ? '⚡ Perlu Perhatian' : '🚨 Pelanggaran Tinggi') }}
                        </p>
                        <p class="text-xs {{ $punctualityPct >= 80 ? 'text-emerald-600' : ($punctualityPct >= 60 ? 'text-amber-600' : 'text-red-600') }} mt-0.5">
                            {{ $lateReturns }} dari {{ $totalLoans }} peminjaman terlambat dikembalikan
                        </p>
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-ink-400 text-sm">Belum ada data peminjaman</div>
            @endif
        </div>
    </div>

    {{-- Loan History --}}
    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
        <div class="p-5 border-b border-ink-100">
            <h2 class="font-semibold text-ink-900">Riwayat Lengkap</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ink-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Buku</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Dipinjam</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Batas</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Dikembalikan</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Denda</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-200">
                    @foreach($loanHistory as $loan)
                    <tr class="hover:bg-ink-50/30 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-ink-800 text-xs">{{ $loan->book->title }}</p>
                            <p class="text-ink-400 text-xs">{{ $loan->book->author->name }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->due_date->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->return_date?->format('d M Y') ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            @if($loan->fine_amount > 0)
                                <span class="text-xs font-semibold {{ $loan->fine_paid ? 'text-emerald-600' : 'text-red-600' }}">
                                    Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-xs text-ink-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                            $statusMap = [
                                'active' => ['bg-blue-100 text-blue-700', 'Aktif'],
                                'overdue' => ['bg-red-100 text-red-700', 'Terlambat'],
                                'returned' => ['bg-emerald-100 text-emerald-700', 'Kembali'],
                            ];
                            $s = $statusMap[$loan->status] ?? ['bg-ink-100 text-ink-700', $loan->status];
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s[0] }}">{{ $s[1] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-ink-100">
            {{ $loanHistory->links() }}
        </div>
    </div>
</div>

<script>
const activityData = @json($monthlyData);
new Chart(document.getElementById('userActivityChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: activityData.map(d => d.month),
        datasets: [{
            label: 'Peminjaman',
            data: activityData.map(d => d.count),
            backgroundColor: 'rgba(224, 119, 16, 0.7)',
            borderColor: '#e07710',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0ece4' }, ticks: { color: '#998a77', stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: '#998a77' } }
        }
    }
});
</script>
@endsection
