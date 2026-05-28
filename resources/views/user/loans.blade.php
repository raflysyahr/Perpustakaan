{{-- resources/views/user/loans.blade.php --}}
@extends('layouts.app')
@section('title', __('loans_page_title'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="font-display text-3xl font-bold text-ink-900">{{ __('loans_page_title') }}</h1>
        <p class="text-ink-500 text-sm mt-1">{{ __('loans_description') }}</p>
    </div>

    {{-- Summary Cards --}}
    {{-- PERBAIKAN: Card ke-3 (Total Fines) dipindah masuk ke dalam grid yang sama --}}
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100 text-center stagger-1">
            <div class="font-display text-2xl font-bold text-blue-600">{{ $activeLoans->count() }}</div>
            <div class="text-xs text-ink-500 mt-0.5">{{ __('loans_currently_borrowed') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100 text-center stagger-2">
            <div class="font-display text-2xl font-bold text-red-600">{{ $activeLoans->where('status', 'overdue')->count() }}</div>
            <div class="text-xs text-ink-500 mt-0.5">{{ __('loans_overdue') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-ink-100 text-center stagger-3">
            <div class="font-display text-2xl font-bold text-{{ $totalFines > 0 ? 'red' : 'emerald' }}-600">
                Rp {{ number_format($totalFines, 0, ',', '.') }}
            </div>
            <div class="text-xs text-ink-500 mt-0.5">{{ __('loans_total_fines') }}</div>
        </div>
    </div>

    {{-- Pending Loans (Menunggu Persetujuan) --}}
    @if($pendingLoans->isNotEmpty())
    <div class="mb-8">
        <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
            <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
            {{ __('loans_pending_approval') }}
        </h2>

        <div class="space-y-3">
            @foreach($pendingLoans as $req)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-ink-100">
                {{-- PERBAIKAN: hapus spasi ganda di class --}}
                <div class="flex items-start gap-4">
                    <img src="{{ $req->book->cover }}" alt="{{ $req->book->title }}"
                        class="w-14 h-20 object-cover rounded-lg shadow-sm flex-shrink-0"
                        onerror="this.src='https://via.placeholder.com/56x80/e07710/fff?text=📚'">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-ink-900 text-sm leading-snug">{{ $req->book->title }}</h3>
                        <p class="text-xs text-ink-500 mt-0.5">{{ $req->book->author->name }}</p>

                        @if($req->reason)
                        <p class="text-xs text-ink-500 mt-1 italic">"{{ $req->reason }}"</p>
                        @endif

                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-xs font-medium rounded-full">
                                {{ __('loans_pending') }}
                            </span>
                            <span class="text-xs text-ink-400">
                                {{ __('loans_submitted') }} {{ $req->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Active Loans --}}
    @if($activeLoans->isNotEmpty())
    <div class="mb-8">
        <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
            {{ __('loans_currently_borrowed_books') }}
        </h2>

        {{-- Grouped by Author --}}
        @foreach($loansByAuthor as $authorName => $loans)
        <div class="mb-4">
            <div class="flex items-center gap-2 mb-2 px-1">
                <div class="w-6 h-6 bg-primary-100 rounded-md flex items-center justify-center text-xs">✍️</div>
                <span class="text-sm font-semibold text-ink-700">{{ $authorName }}</span>
                <span class="text-xs text-ink-400">({{ $loans->count() }} books)</span>
            </div>

            <div class="space-y-3">
                @foreach($loans as $loan)
                @php
                    $canExtend = $loan->canExtend();
                    $hasQueue  = isset($bookIdsWithQueue[$loan->book_id]);
                @endphp

                <div class="relative book-card bg-white rounded-2xl p-5 shadow-sm border border-ink-100 overflow-hidden stagger-{{ $loop->index + 1 }} pl-7">

                    {{-- Overdue warning badge --}}
                    @if($loan->status === 'overdue')
                        <div class="absolute top-3 right-2 px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-[10px] font-bold animate-pulse">
                            {{ __('loans_overdue_badge') }}
                        </div>
                    @endif

                    {{-- Book Info --}}
                    {{-- PERBAIKAN: hapus spasi ganda di class "flex  items-start" --}}
                    <div class="flex items-start gap-4">
                        <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}"
                            class="w-20 h-20 object-cover rounded-lg shadow-sm flex-shrink-0"
                            onerror="this.src='https://via.placeholder.com/56x80/e07710/fff?text=📚'">
                        <div class="flex-1 min-w-0">
                            {{-- PERBAIKAN: hapus baris kosong berlebih --}}
                            <h3 class="font-semibold text-ink-900 text-sm leading-snug">{{ $loan->book->title }}</h3>
                            <p class="text-xs text-ink-500 mt-0.5">{{ $loan->book->publisher->name ?? '' }} · {{ $loan->book->publish_year }}</p>
                        </div>
                    </div>

                    {{-- Loan Meta Grid --}}
                    {{-- PERBAIKAN: hapus wrapper <div><div> yang tidak perlu --}}
                    <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <p class="text-xs text-ink-400">{{ __('loans_loan_code') }}</p>
                            <code class="text-xs font-medium text-ink-700 bg-ink-50 px-1.5 py-0.5 rounded">{{ $loan->loan_code }}</code>
                        </div>
                        <div>
                            <p class="text-xs text-ink-400">{{ __('loans_loan_date') }}</p>
                            <p class="text-xs font-medium text-ink-700">{{ $loan->loan_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-ink-400">{{ __('loans_due_date') }}</p>
                            <p class="text-xs font-medium {{ $loan->status === 'overdue' ? 'text-red-600' : 'text-ink-700' }}">
                                {{ $loan->due_date->format('d M Y') }}
                            </p>
                        </div>
                        <div>
                            @if($loan->status === 'overdue')
                                <p class="text-xs text-red-400">{{ __('loans_fine_est') }}</p>
                                <p class="text-xs font-bold text-red-600">Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }}</p>
                            @else
                                <p class="text-xs text-ink-400">{{ __('loans_time_left') }}</p>
                                <p class="text-xs font-semibold text-emerald-600">{{ $loan->days_remaining }} {{ __('loans_days_left') }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Extend Button --}}
                    @if($canExtend)
                        <form method="POST" action="{{ route('user.loan.extend', $loan) }}" class="mt-2">
                            @csrf @method('PUT')
                            <button type="submit" class="flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-lg hover:bg-blue-200">
                                ⏰ {{ __('loans_extend_3_days') }}
                            </button>
                        </form>
                    @elseif($loan->is_extended && $loan->extended_at)
                        <div class="mt-2">
                            <span class="text-xs text-ink-400">✓ {{ __('loans_extended') }} {{ $loan->extended_at->format('d M') }}</span>
                            @if($hasQueue)
                                <p class="text-xs text-amber-600">{{ __('loans_cannot_extend_queue') }}</p>
                            @endif
                        </div>
                    @elseif($hasQueue && ($loan->status === 'overdue' || $loan->days_remaining <= 0))
                        <div class="mt-2">
                            <span class="text-xs text-amber-600">{{ __('loans_cannot_extend_books_queue') }}</span>
                        </div>
                    @elseif($loan->status === 'overdue' || $loan->days_remaining <= 0)
                        <div class="mt-2">
                            <span class="text-xs text-red-500">{{ __('loans_cannot_extend') }}</span>
                        </div>
                    @endif

                    {{-- Deposit Status --}}
                    @if($loan->hasDeposit())
                    <div class="mt-3 p-2 rounded-lg border
                        @if($loan->isDepositPaid()) bg-emerald-50 border-emerald-200
                        @elseif($loan->isDepositPending()) bg-amber-50 border-amber-200
                        @else bg-ink-50 border-ink-200 @endif">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                @if($loan->isDepositPaid())
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-xs font-medium text-emerald-700">{{ __('loans_deposit_paid', ['amount' => number_format($loan->deposit_amount, 0, ',', '.')]) }}</span>
                                @elseif($loan->isDepositPending())
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-xs font-medium text-amber-700">{{ __('loans_deposit_label', ['amount' => number_format($loan->deposit_amount, 0, ',', '.')]) }}</span>
                                @else
                                    <svg class="w-4 h-4 text-ink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7"/></svg>
                                    <span class="text-xs font-medium text-ink-600">{{ __('loans_deposit_label', ['amount' => number_format($loan->deposit_amount, 0, ',', '.')]) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- PERBAIKAN: hapus wrapper <div><div> yang tidak perlu --}}
                    @if($loan->isDepositPending())
                        <div class="mt-2">
                            <button type="button"
                                onclick="document.getElementById('depositModal{{ $loan->id }}').style.display='flex'"
                                class="flex items-center gap-1 px-2 py-1 bg-emerald-500 text-white text-xs font-medium rounded-lg hover:bg-emerald-600">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                {{ __('loans_confirm_deposit') }}
                            </button>
                        </div>
                    @endif
                    @endif

                    {{-- Reading Progress / Bookmark --}}
                    <div class="mt-3" x-data="{ open{{ $loan->id }}: false }">
                        <button @click="open{{ $loan->id }} = !open{{ $loan->id }}" class="flex items-center gap-2 text-xs text-primary-600 hover:text-primary-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                            <span>{{ __('loans_bookmark', ['page' => $loan->current_page ?? 0, 'total' => $loan->total_pages ?? $loan->book->total_pages ?? '?']) }}</span>
                        </button>

                        <div x-show="open{{ $loan->id }}" x-transition class="mt-2 p-3 bg-primary-50 rounded-lg">
                            <form onsubmit="event.preventDefault(); updateBookmark({{ $loan->id }}, this)">
                                <div class="grid grid-cols-2 gap-2 mb-2">
                                    <div>
                                        <label class="text-xs text-ink-500">{{ __('loans_current_page') }}</label>
                                        <input type="number" name="current_page"
                                            value="{{ $loan->current_page ?? 0 }}"
                                            min="0"
                                            max="{{ $loan->total_pages ?? $loan->book->total_pages ?? 0 }}"
                                            class="w-full px-2 py-1.5 text-sm border rounded-lg">
                                    </div>
                                    <div>
                                        <label class="text-xs text-ink-500">{{ __('loans_total_pages') }}</label>
                                        <p class="text-sm font-medium text-ink-700">{{ $loan->total_pages ?? $loan->book->total_pages ?? '?' }}</p>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="text-xs text-ink-500">{{ __('loans_notes_optional') }}</label>
                                    <textarea name="notes" rows="2" class="w-full px-2 py-1.5 text-sm border rounded-lg"
                                        placeholder="{{ __('loans_notes_placeholder') }}">{{ $loan->bookmark_notes ?? '' }}</textarea>
                                </div>
                                <button type="submit" class="px-3 py-1.5 bg-primary-500 text-white text-xs rounded-lg hover:bg-primary-600">
                                    💾 {{ __('loans_save_bookmark') }}
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="mb-8 bg-white rounded-2xl p-10 text-center border border-ink-100">
        <div class="text-5xl mb-3">📭</div>
        <h3 class="font-semibold text-ink-700 mb-1">{{ __('loans_no_books') }}</h3>
        <p class="text-sm text-ink-400 mb-4">{{ __('loans_no_books_desc') }}</p>
        <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 text-white text-sm font-medium rounded-xl hover:bg-primary-600 transition-colors">
            {{ __('loans_explore_books') }}
        </a>
    </div>
    @endif

    {{-- Deposit Modals --}}
    @foreach($activeLoans->where('deposit_status', 'pending') as $loan)
    <div id="depositModal{{ $loan->id }}"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink-900/50"
        style="display: none;"
        onclick="if(event.target === this) this.style.display='none'">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-700 px-4 sm:px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-display text-base sm:text-lg font-bold">{{ __('loans_confirm_deposit_title') }}</h3>
                <button type="button"
                    onclick="document.getElementById('depositModal{{ $loan->id }}').style.display='none'"
                    class="text-white/80 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-4 sm:p-6">
                <p class="text-xs sm:text-sm text-ink-600 mb-4">{{ __('loans_deposit_instructions') }}</p>
                <form method="POST" action="{{ route('user.loan.pay-deposit', $loan) }}" class="space-y-4">
                    @csrf
                    <input type="text" name="deposit_code" required
                        class="w-full px-4 py-3 text-center text-lg font-mono uppercase border-2 border-ink-200 rounded-xl focus:border-emerald-500 focus:ring-0 focus:outline-none"
                        placeholder="XXXXXXXX" maxlength="8">
                    <button type="submit" class="w-full py-3 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition-colors text-sm sm:text-base">
                        {{ __('loans_verify') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    {{-- History --}}
    <div>
        <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
            {{ __('loans_history') }}
        </h2>

        @if($historyLoans->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-ink-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-ink-50 text-left">
                            <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">{{ __('loans_th_book') }}</th>
                            <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">{{ __('loans_th_borrowed') }}</th>
                            <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">{{ __('loans_th_returned') }}</th>
                            <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">{{ __('loans_th_fine') }}</th>
                            <th class="px-5 py-3 text-xs font-semibold text-ink-500 uppercase">{{ __('loans_th_status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-200">
                        @foreach($historyLoans as $loan)
                        <tr class="hover:bg-ink-50/30 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-ink-800 text-xs">{{ $loan->book->title }}</p>
                                <p class="text-ink-400 text-xs">{{ $loan->book->author->name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->loan_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5 text-xs text-ink-600">{{ $loan->return_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if($loan->fine_amount > 0)
                                    <span class="text-xs font-semibold {{ $loan->fine_paid ? 'text-emerald-600' : 'text-red-600' }}">
                                        Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}
                                        @if($loan->fine_paid)
                                            <span class="text-xs">({{ __('loans_paid') }})</span>
                                        @endif
                                    </span>
                                @else
                                    <span class="text-xs text-ink-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('loans_returned') }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-ink-100">
                {{ $historyLoans->links() }}
            </div>
        </div>
        @else
        <div class="bg-ink-50 rounded-2xl p-8 text-center">
            <p class="text-sm text-ink-400">{{ __('loans_no_history') }}</p>
        </div>
        @endif
    </div>

</div>
@endsection

