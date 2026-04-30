{{-- resources/views/admin/loans/fines.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Denda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink-900">Kelola Denda</h1>
            <p class="text-ink-500 text-sm mt-0.5">Kelola seluruh denda keterlambatan</p>
        </div>
        <div class="bg-gradient-to-br from-ink-900 to-ink-800 rounded-2xl p-5 text-white">
            <p class="text-ink-400 text-xs font-medium mb-1">Total Denda Belum Lunas</p>
            <p class="font-display text-2xl font-bold">Rp {{ number_format($totalFinesUnpaid, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap items-center gap-3 mb-6 bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="user_name" value="{{ request('user_name') }}" placeholder="Cari nama anggota..."
                class="w-full px-4 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm">
        </div>
        <select name="status" class="px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm">
            <option value="">Semua</option>
            <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-primary-500 text-white text-sm font-medium rounded-xl hover:bg-primary-600 transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['status','user_name']))
            <a href="{{ route('admin.loans.fines') }}" class="px-4 py-2.5 border border-red-200 text-red-600 text-sm font-medium rounded-xl hover:bg-red-50 transition-colors">Reset</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ink-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Kode</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Anggota</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Buku</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Jumlah Denda</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-200">
                    @forelse($fines as $loan)
                    <tr class="hover:bg-ink-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <code class="text-xs truncate bg-ink-100 px-2 py-0.5 rounded">{{ $loan->loan_code }}</code>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-gradient-to-br from-primary-200 to-primary-400 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($loan->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <a href="{{ route('admin.users.stats', $loan->user) }}" class="text-xs font-medium text-primary-600 hover:underline">{{ $loan->user->name }}</a>
                                    <p class="text-xs text-ink-400">{{ '@' . $loan->user->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 max-w-[180px]">
                            <p class="text-xs font-medium text-ink-800 truncate">{{ $loan->book->title }}</p>
                            <p class="text-xs text-ink-400">{{ $loan->book->author->name }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-xs font-medium text-ink-700">{{ $loan->due_date->format('d M Y') }}</p>
                            @if($loan->status === 'overdue' || ($loan->status !== 'returned' && $loan->due_date < now()))
                                <p class="text-xs text-red-500 font-semibold">+{{ (int)($loan->due_date->diffInDays(now())) }} hari</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                                $fineAmount = $loan->fine_amount;
                                if (!$loan->fine_paid && $loan->status !== 'returned' && $loan->due_date < now()) {
                                    $daysLate = $loan->due_date->diffInDays(now());
                                    $fineAmount = $daysLate * ($loan->book->late_fee_per_day ?? 1000);
                                }
                            @endphp
                            <p class="text-xs font-semibold text-red-600">Rp {{ number_format($fineAmount, 0, ',', '.') }}</p>
                            @if($loan->fine_paid)
                                <span class="text-xs text-emerald-600">✓ Lunas</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                            $statusConfig = [
                                'active'   => 'bg-blue-100 text-blue-700',
                                'overdue'  => 'bg-red-100 text-red-700',
                                'returned' => 'bg-emerald-100 text-emerald-700',
                            ];
                            $statusLabel = [
                                'active'   => 'Aktif',
                                'overdue'  => 'Terlambat',
                                'returned' => 'Dikembalikan',
                            ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusConfig[$loan->status] ?? 'bg-ink-100 text-ink-600' }}">
                                {{ $statusLabel[$loan->status] ?? $loan->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if(!$loan->fine_paid)
                                @if($loan->status !== 'returned')
                                    <form method="POST" action="{{ route('admin.loans.return', $loan) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white text-xs font-semibold rounded-lg transition-colors">
                                            Terima
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.loans.pay-fine', $loan) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold rounded-lg transition-colors">
                                            Bayar
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs text-ink-400">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <div class="text-4xl mb-2">📭</div>
                            <p class="text-sm text-ink-400">Tidak ada data denda</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-ink-100 flex items-center justify-between">
            <p class="text-xs text-ink-400">Menampilkan {{ $fines->firstItem() ?? 0 }}–{{ $fines->lastItem() ?? 0 }} dari {{ $fines->total() }} data</p>
            {{ $fines->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
