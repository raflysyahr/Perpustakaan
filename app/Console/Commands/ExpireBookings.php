<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpireBookings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'bookings:expire';

    /**
     * The console command description.
     */
    protected $description = 'Cancel expired active bookings and activate the next waiting booking in queue';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('[' . now() . '] Running booking expiry check...');

        DB::transaction(function () {

            // Step 1: Ambil semua booking yang sudah expired (status active, expires_at sudah lewat)
            $expiredBookings = DB::table('bookings')
                ->where('status', 'active')
                ->where('expires_at', '<', now())
                ->get();

            $this->info($expiredBookings);
            $this->info(now());
            if ($expiredBookings->isEmpty()) {
                $this->info('No expired bookings found.');
                return;
            }

            foreach ($expiredBookings as $booking) {

                // Step 2: Cancel booking yang expired
                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'status'     => 'cancelled',
                        'updated_at' => now(),
                    ]);

                $this->warn("Booking ID {$booking->id} (user_id: {$booking->user_id}, book_id: {$booking->book_id}) → CANCELLED (expired)");

                Log::info("Booking expired and cancelled", [
                    'booking_id' => $booking->id,
                    'user_id'    => $booking->user_id,
                    'book_id'    => $booking->book_id,
                    'expired_at' => $booking->expires_at,
                ]);

                // Step 3: Tambah kembali available_stock buku
                DB::table('books')
                    ->where('id', $booking->book_id)
                    ->increment('available_stock');

                $this->info("Book ID {$booking->book_id} available_stock +1");

                // Step 4: Cari booking waiting berikutnya (antrian pertama) untuk buku ini
                $nextBooking = DB::table('bookings')
                    ->where('book_id', $booking->book_id)
                    ->where('status', 'waiting')
                    ->orderBy('created_at', 'asc')
                    ->first();

                if ($nextBooking) {
                    // Step 5: Activate booking berikutnya
                    DB::table('bookings')
                        ->where('id', $nextBooking->id)
                        ->update([
                            'status'       => 'active',
                            'activated_at' => now(),
                            'expires_at'   => now()->addMinutes(30),
                            'updated_at'   => now(),
                        ]);

                    // Step 6: Kurangi kembali available_stock karena langsung dipakai antrian berikutnya
                    DB::table('books')
                        ->where('id', $booking->book_id)
                        ->decrement('available_stock');

                    $this->info("Next booking ID {$nextBooking->id} (user_id: {$nextBooking->user_id}) → ACTIVE (expires in 30 min)");

                    Log::info("Next booking in queue activated", [
                        'booking_id'   => $nextBooking->id,
                        'user_id'      => $nextBooking->user_id,
                        'book_id'      => $booking->book_id,
                        'activated_at' => now(),
                        'expires_at'   => now()->addMinutes(30),
                    ]);
                } else {
                    $this->info("No waiting bookings for book ID {$booking->book_id}. Stock available.");
                }
            }
        });

        $this->info('[' . now() . '] Done.');

        return Command::SUCCESS;
    }
}

