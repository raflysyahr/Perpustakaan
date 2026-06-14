<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = Withdrawal::with('user')
                        ->latest()
                        ->paginate(10);

        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function approve(Request $request, $id)
    {
        $withdrawal = Withdrawal::where('id', $id)
                        ->where('status', 'pending')
                        ->firstOrFail();

        DB::transaction(function () use ($withdrawal, $request) {
            $wallet = $withdrawal->user->wallet;

            // Validasi locked_balance cukup
            if ($wallet->locked_balance < $withdrawal->amount) {
                throw new \RuntimeException('Saldo terkunci tidak mencukupi untuk withdraw ini.');
            }

            // Kurangi locked_balance — uang beneran keluar
            $wallet->decrement('locked_balance', $withdrawal->amount);

            $withdrawal->update([
                'status'       => 'approved',
                'note'         => $request->note,
                'processed_at' => now(),
            ]);

            // Update status transaksi wallet
            WalletTransaction::where('user_id', $withdrawal->user_id)
                ->where('type', 'withdraw')
                ->where('status', 'pending')
                ->latest()
                ->first()
                ?->update(['status' => 'success']);
        });

        return response()->json(['message' => 'Withdraw disetujui']);
    }

    public function reject(Request $request, $id)
    {
        $withdrawal = Withdrawal::where('id', $id)
                        ->where('status', 'pending')
                        ->firstOrFail();

        DB::transaction(function () use ($withdrawal, $request) {
            // Kembalikan saldo ke user — locked_balance → balance
            $withdrawal->user->wallet->unlockBalance($withdrawal->amount);

            $withdrawal->update([
                'status'       => 'rejected',
                'note'         => $request->note,
                'processed_at' => now(),
            ]);

            // Update status transaksi wallet
            WalletTransaction::where('user_id', $withdrawal->user_id)
                ->where('type', 'withdraw')
                ->where('status', 'pending')
                ->latest()
                ->first()
                ?->update(['status' => 'failed']);
        });

        return response()->json(['message' => 'Withdraw ditolak, saldo dikembalikan']);
    }
}
