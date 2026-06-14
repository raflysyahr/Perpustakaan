<?php

namespace App\Http\Controllers;

use App\Models\WalletTransaction;
use App\Models\Wallet;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Handle notifikasi pembayaran dari Midtrans.
     * Endpoint ini dipanggil otomatis oleh Midtrans setelah user bayar.
     */
    public function notification(Request $request)
{
    try {
        // ─── STEP 1: Ambil data langsung dari request body ───
        $payload     = $request->all();
        $orderId     = $payload['order_id'] ?? null;
        $statusCode  = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $transStatus = $payload['transaction_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        Log::info('[MIDTRANS] Notification received', [
            'order_id' => $orderId,
            'status'   => $transStatus,
            'amount'   => $grossAmount,
            'payment'  => $paymentType,
        ]);

        // ─── STEP 2: Verifikasi signature key ───
        $serverKey    = config('midtrans.server_key');
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== ($payload['signature_key'] ?? '')) {
            Log::warning('[MIDTRANS] Invalid signature', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // ─── STEP 3: Cari transaksi di DB ───
        $transaction = WalletTransaction::where('order_id', $orderId)->first();

        if (!$transaction) {
            Log::warning('[MIDTRANS] Transaction not found', ['order_id' => $orderId]);
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // ─── STEP 4: Cegah double processing ───
        if ($transaction->status === 'success') {
            Log::info('[MIDTRANS] Already processed', ['order_id' => $orderId]);
            return response()->json(['message' => 'Already processed'], 200);
        }

        // ─── STEP 5: Proses berdasarkan status transaksi ───
        if ($transStatus === 'settlement' || ($transStatus === 'capture' && $fraudStatus === 'accept')) {
            $this->handleSuccess($transaction);
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
            $this->handleFailed($transaction, $transStatus);
        } elseif ($transStatus === 'pending') {
            Log::info('[MIDTRANS] Payment still pending', ['order_id' => $orderId]);
        }

        return response()->json(['message' => 'OK'], 200);

    } catch (\Exception $e) {
        Log::error('[MIDTRANS] Notification error: ' . $e->getMessage());
        return response()->json(['message' => 'Server error'], 500);
    }
}

    /**
     * Handle transaksi sukses → tambah saldo wallet user.
     */
    private function handleSuccess(WalletTransaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            // Lock wallet untuk menghindari race condition
            $wallet = Wallet::where('user_id', $transaction->user_id)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw new \Exception('Wallet not found for user: ' . $transaction->user_id);
            }

            // Update status transaksi
            $transaction->update(['status' => 'success']);

            // Tambah saldo wallet
            $wallet->increment('balance', $transaction->amount);

            Log::info('[MIDTRANS] Topup success', [
                'user_id'    => $transaction->user_id,
                'amount'     => $transaction->amount,
                'new_balance' => $wallet->fresh()->balance,
            ]);

            // Kirim notifikasi ke user
            Notification::create([
                'user_id' => $transaction->user_id,
                'title'   => 'Topup Berhasil',
                'message' => 'Saldo wallet kamu berhasil ditambahkan sebesar Rp ' .
                             number_format($transaction->amount, 0, ',', '.'),
                'type'    => 'success',
                'icon'    => 'check-circle',
            ]);
        });
    }

    /**
     * Handle transaksi gagal/expired/cancel.
     */
    private function handleFailed(WalletTransaction $transaction, string $reason): void
    {
        $statusMap = [
            'cancel' => 'failed',
            'deny'   => 'failed',
            'expire' => 'expired',
        ];

        $newStatus = $statusMap[$reason] ?? 'failed';

        $transaction->update(['status' => $newStatus]);

        Log::info('[MIDTRANS] Payment failed', [
            'order_id' => $transaction->order_id,
            'reason'   => $reason,
        ]);

        // Notifikasi ke user
        Notification::create([
            'user_id' => $transaction->user_id,
            'title'   => 'Topup Gagal',
            'message' => 'Topup sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') .
                         ' ' . ($reason === 'expire' ? 'kadaluarsa' : 'gagal/dibatalkan') . '.',
            'type'    => 'error',
            'icon'    => 'x-circle',
        ]);
    }
}

