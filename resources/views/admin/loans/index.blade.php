{{-- resources/views/admin/loans/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Manajemen Peminjaman')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ showModal: false, returnUrl: '', bookTitle: '' }">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink-900">Manajemen Peminjaman</h1>
            <p class="text-ink-500 text-sm mt-0.5">Kelola seluruh peminjaman buku</p>
        </div>
        <div class="flex gap-2">
            @if($overdueCount > 0)
            <span class="flex items-center gap-1.5 px-3 py-2 bg-red-50 text-red-700 rounded-xl text-xs font-semibold border border-red-100">
                <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                {{ $overdueCount }} Terlambat
            </span>
            @endif
            @if($dueTodayCount > 0)
            <span class="flex items-center gap-1.5 px-3 py-2 bg-amber-50 text-amber-700 rounded-xl text-xs font-semibold border border-amber-100">
                ⏰ {{ $dueTodayCount }} Jatuh Tempo Hari Ini
            </span>
            @endif
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap items-center gap-3 mb-6 bg-white rounded-2xl p-4 shadow-sm border border-ink-100">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="user_name" value="{{ request('user_name') }}" placeholder="Cari nama anggota..."
                class="w-full px-4 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm">
        </div>
        <select name="status" class="px-3 py-2.5 rounded-xl border border-ink-200 focus:border-primary-400 outline-none text-sm">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Terlambat</option>
            <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-primary-500 text-white text-sm font-medium rounded-xl hover:bg-primary-600 transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['status','user_name']))
            <a href="{{ route('admin.loans.index') }}" class="px-4 py-2.5 border border-red-200 text-red-600 text-sm font-medium rounded-xl hover:bg-red-50 transition-colors">Reset</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ink-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Kodee</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Anggota</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Buku</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Dipinjam</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Denda</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Deposit</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100/30">
                    @forelse($loans as $loan)
                    <tr class="hover:bg-ink-100/10 transition-colors {{ $loan->status === 'overdue' ? 'dark:bg-red-50/10 bg-red-500/10' : '' }}">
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
                        <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->loan_date->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <p class="text-xs font-medium {{ $loan->status === 'overdue' ? 'text-red-600' : 'text-ink-700' }}">{{ $loan->due_date->format('d M Y') }}</p>
                            @if($loan->status === 'overdue')
                                <p class="text-xs text-red-500 font-semibold">+{{ $loan->days_overdue }} hari</p>
                            @elseif($loan->status === 'active')
                                <p class="text-xs text-emerald-600">{{ $loan->days_remaining }} hari lagi</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($loan->fine_amount > 0)
                                <div>
                                    <p class="text-xs font-semibold text-red-600">Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</p>
                                    @if(!$loan->fine_paid)
                                        <form method="POST" action="{{ route('admin.loans.pay-fine', $loan) }}" class="mt-1">
                                            @csrf
                                            <button type="submit" class="text-xs text-primary-600 hover:underline">Tandai Lunas</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-emerald-600">✓ Lunas</span>
                                    @endif
                                </div>
                            @elseif($loan->status === 'overdue')
                                <p class="text-xs font-semibold text-red-600">Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }} (est.)</p>
                            @else
                                <span class="text-xs text-ink-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($loan->hasDeposit())
                                @if($loan->isDepositPaid())
                                    <span class="text-xs font-semibold text-emerald-600">✓ Lunas</span>
                                @elseif($loan->isDepositPending())
                                    <div>
                                        <span class="text-xs font-semibold text-amber-600">Menunggu</span>
                                        <p class="text-xs text-ink-400 mt-0.5">Kode: <code class="bg-amber-100 px-1 rounded font-mono">{{ $loan->deposit_code }}</code></p>
                                    </div>
                                @else
                                    <span class="text-xs text-ink-400">—</span>
                                @endif
                            @else
                                <span class="text-xs text-ink-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                            $statusConfig = [
                                'active'   => 'bg-blue-100 text-blue-700',
                                'overdue'  => 'bg-red-100 text-red-700',
                                'returned' => 'bg-emerald-100 text-emerald-700',
                                'pending'  => 'bg-amber-100 text-amber-700',
                                'lost'     => 'bg-ink-100 text-ink-600',
                            ];
                            $statusLabel = [
                                'active'   => 'Aktif',
                                'overdue'  => 'Terlambat',
                                'returned' => 'Dikembalikan',
                                'pending'  => 'Menunggu',
                                'lost'     => 'Hilang',
                            ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusConfig[$loan->status] ?? 'bg-ink-100 text-ink-600' }}">
                                {{ $statusLabel[$loan->status] ?? $loan->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                                $canReturn = in_array($loan->status, ['active', 'overdue']);
                                // If book requires deposit, must be paid first
                                if ($canReturn && $loan->hasDeposit() && !$loan->isDepositPaid()) {
                                    $canReturn = false;
                                }
                            @endphp
                            @if(in_array($loan->status, ['active', 'overdue']))
                                @if($canReturn)
                                    <button type="button" @click="showModal = true; returnUrl = '{{ route('admin.loans.return', $loan) }}'; bookTitle = '{{ addslashes($loan->book->title) }}'" class="px-3 py-1.5 bg-primary-500 hover:bg-primary-600 text-white text-xs font-semibold rounded-lg transition-colors">
                                        Kembalikan
                                    </button>
                                @elseif($loan->hasDeposit() && !$loan->isDepositPaid())
                                    <span class="text-xs text-amber-600" title="Menunggu deposit lunas">⏳ Menunggu</span>
                                @endif
                            @else
                                <span class="text-xs text-ink-300">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center">
                            <div class="text-4xl mb-2">📭</div>
                            <p class="text-sm text-ink-400">Tidak ada data peminjaman</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-ink-100 flex items-center justify-between">
            <p class="text-xs text-ink-400">Menampilkan {{ $loans->firstItem() ?? 0 }}–{{ $loans->lastItem() ?? 0 }} dari {{ $loans->total() }} data</p>
            {{ $loans->withQueryString()->links() }}
        </div>
    </div>

    {{-- Modal Konfirmasi --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center" role="dialog">
        <div x-show="showModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-ink-900/50 backdrop-blur-sm" @click="showModal = false"></div>

        <div x-show="showModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-display text-xl font-bold text-ink-900 mb-2">Konfirmasi Pengembalian</h3>
                <p class="text-ink-600 mb-6">Apakah Anda yakin ingin mengembalikan buku <span class="font-semibold text-ink-800" x-text="bookTitle"></span>?</p>

                <div class="flex gap-3">
                    <button type="button" @click="showModal = false" class="flex-1 px-4 py-2.5 border border-ink-300 text-ink-700 font-semibold rounded-xl hover:bg-ink-50 transition-colors">
                        Batal
                    </button>
                    <form :action="returnUrl" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
                            Ya, Kembalikan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
