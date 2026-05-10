<?php
namespace App\Http\Controllers;

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\Booking;
use App\Models\Category;
use App\Models\LoanRequest;
use App\Models\Notification;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function userDashboard()
    {
        $user = Auth::user();

        $activeLoans = BookLoan::with('book.author')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'overdue'])
            ->orderBy('due_date')
            ->get();

        $bookings = Booking::with('book')
            ->where('user_id', $user->id)
            ->whereIn('status', ['waiting', 'active'])
            ->orderBy('created_at', 'desc')
            ->get();

        $loansWithBookmark = $activeLoans->filter(fn($loan) => $loan->current_page > 0);

        $wishlists = Wishlist::where('user_id', $user->id)->count();

        $stats = [
            'totalLoans' => $activeLoans->count(),
            'overdue' => $activeLoans->where('status', 'overdue')->count(),
            'totalBookings' => $bookings->count(),
            'totalBookmarks' => $loansWithBookmark->count(),
            'totalWishlist' => $wishlists,
        ];

        $wishlists = Wishlist::with('book.author')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('activeLoans', 'bookings', 'loansWithBookmark', 'stats', 'wishlists'));
    }

    public function myWishlist()
    {
        $wishlists = Wishlist::with('book.author', 'book.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('user.wishlist', compact('wishlists'));
    }

    public function addToWishlist(Book $book)
    {
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Buku sudah ada di wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
        ]);

        return back()->with('success', 'Buku ditambahkan ke wishlist!');
    }

    public function removeFromWishlist(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $wishlist->delete();

        return back()->with('success', 'Buku dihapus dari wishlist.');
    }

    public function myLoans()
    {
        $user = Auth::user();
        $activeLoans = BookLoan::with('book.author')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'overdue'])
            ->orderBy('due_date')
            ->get();

        $pendingLoans = LoanRequest::with('book.author')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by author
        $loansByAuthor = $activeLoans->groupBy(fn($loan) => $loan->book->author->name);

        $historyLoans = BookLoan::with('book.author')
            ->where('user_id', $user->id)
            ->where('status', 'returned')
            ->latest()
            ->paginate(10);

        //$totalFines = $user->totalFines();
// Denda dari pinjaman yang sudah dikembalikan tapi belum lunas
$returnedFines = BookLoan::where('user_id', $user->id)
    ->where('status', 'returned')
    ->where('fine_paid', false)
    ->where('fine_amount', '>', 0)
    ->sum('fine_amount');

// Denda berjalan dari pinjaman aktif/overdue yang sudah lewat due_date
$overdueLoans = BookLoan::with('book')
    ->where('user_id', $user->id)
    ->whereIn('status', ['active', 'overdue'])
    ->where('due_date', '<', today())
    ->get();

$overdueFines = 0;
foreach ($overdueLoans as $loan) {
    $daysLate = $loan->due_date->diffInDays(today());
    $overdueFines += $daysLate * ($loan->book->late_fee_per_day ?? 1000);
}

$totalFines = $returnedFines + $overdueFines;

        return view('user.loans', compact('activeLoans', 'pendingLoans', 'loansByAuthor', 'historyLoans', 'totalFines'));
    }

    public function myBookings()
    {
        $bookings = Booking::with('book')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['waiting', 'active'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.bookings', compact('bookings'));
    }

    public function requestLoan(Request $request, Book $book)
    {
        $user = Auth::user();

        // Phone verification required only for rare books (risk_level = high)
        if ($book->risk_level === 'high' && !$user->phone_verified) {
            return redirect()->route('user.phone-verify')->with('error', 'Anda harus verifikasi nomor telepon terlebih dahulu untuk meminjam buku langka.');
        }

        // Check if user can borrow based on booking rules
        if (!Booking::canUserBorrow($user->id, $book->id, $book)) {
            $activeBookings = Booking::getActiveBookingsCount($book->id);
            if ($activeBookings > 0) {
                return back()->with('error', 'Buku ini sedang diprioritaskan untuk pengguna booking. Silakan lakukan booking atau tunggu hingga booking selesai.');
            }
            return back()->with('error', 'Buku tidak tersedia.');
        }

        $existingRequest = LoanRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Anda sudah mengajukan peminjaman buku ini.');
        }

        // Check if user has active booking - mark it as completed
        if (Booking::hasActiveBooking($user->id, $book->id)) {
            $activeBooking = Booking::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->where('status', 'active')
                ->first();
            if ($activeBooking) {
                $activeBooking->update(['status' => 'completed']);
            }
        }

        LoanRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil diajukan!');
    }












public function bookLoan(Request $request, Book $book)
{
    $user = Auth::user();

    \Log::info('[BOOKING DEBUG] bookLoan called', [
        'user_id'              => $user->id,
        'user_name'            => $user->name,
        'book_id'              => $book->id,
        'book_title'           => $book->title,
        'book_available_stock' => $book->available_stock,
        'book_isAvailable'     => $book->isAvailable(),
        'risk_level'           => $book->risk_level,
        'phone_verified'       => $user->phone_verified,
    ]);

    if ($book->risk_level === 'high' && !$user->phone_verified) {
        \Log::warning('[BOOKING DEBUG] Redirect to phone-verify - high risk book');
        return redirect()->route('user.phone-verify')
            ->with('error', 'Anda harus verifikasi nomor telepon terlebih dahulu untuk buku langka.');
    }

    // Cek existing booking SEBELUM masuk transaction (tidak perlu lock di sini)
    $existingBookings = Booking::where('user_id', $user->id)
        ->where('book_id', $book->id)
        ->get();

    \Log::info('[BOOKING DEBUG] Existing booking check', [
        'existing_count'    => $existingBookings->count(),
        'existing_statuses' => $existingBookings->pluck('status')->toArray(),
    ]);

    $activeOrWaiting = $existingBookings->whereIn('status', ['waiting', 'active'])->first();
    if ($activeOrWaiting) {
        if ($activeOrWaiting->status === 'active') {
            return back()->with('error', 'Anda sudah memiliki booking aktif untuk buku ini. Silakan lakukan peminjaman.');
        }
        return back()->with('error', 'Anda sudah memesan buku ini.');
    }

    $nonCompletedCancelled = $existingBookings->whereNotIn('status', ['completed', 'cancelled']);
    if ($nonCompletedCancelled->count() > 0) {
        return back()->with('error', 'Terdapat booking yang belum selesai. Silakan hubungi admin.');
    }

    // Hapus booking lama di luar transaction — tidak perlu lock
    $oldBookings = $existingBookings->whereIn('status', ['completed', 'cancelled']);
    if ($oldBookings->count() > 0) {
        \Log::info('[BOOKING DEBUG] Deleting old completed/cancelled bookings', [
            'count' => $oldBookings->count(),
            'ids'   => $oldBookings->pluck('id')->toArray(),
        ]);
        Booking::whereIn('id', $oldBookings->pluck('id'))->delete();
    }

    try {
        DB::transaction(function () use ($user, $book) {
            // Lock row buku — blokir proses lain baca stok bersamaan
            $freshBook = Book::lockForUpdate()->find($book->id);

            \Log::info('[BOOKING DEBUG] Stock check (inside lock)', [
                'isAvailable'    => $freshBook->isAvailable(),
                'available_stock'=> $freshBook->available_stock,
            ]);

            if ($freshBook->isAvailable()) {
                throw new \Exception('Buku tersedia. Silakan langsung mengajukan peminjaman.');
            }

            // Cek ulang di dalam lock — cegah double booking concurrent
            $duplicateCheck = Booking::where('user_id', $user->id)
                ->where('book_id', $freshBook->id)
                ->whereIn('status', ['waiting', 'active'])
                ->exists();

            if ($duplicateCheck) {
                throw new \Exception('Anda sudah memesan buku ini.');
            }

            \Log::info('[BOOKING DEBUG] Creating booking...');
            $booking = Booking::create([
                'user_id' => $user->id,
                'book_id' => $freshBook->id,
                'status'  => 'waiting',
            ]);

            \Log::info('[BOOKING DEBUG] Booking created', [
                'booking_id' => $booking->id,
                'status'     => $booking->status,
            ]);

            Notification::create([
                'user_id'    => $user->id,
                'title'      => 'Berhasil Masuk Antrian',
                'message'    => "Anda masuk dalam antrian booking untuk buku \"{$freshBook->title}\". Anda akan di-notify ketika giliran tiba.",
                'type'       => 'success',
                'icon'       => 'clock',
                'action_url' => route('user.bookings'),
            ]);
        });

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }

    return back()->with('success', 'Anda masuk dalam antrian booking. Anda akan di-notify.');
}













    public function cancelBooking(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        if (!in_array($booking->status, ['waiting', 'active'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        // Tambah: catat apakah booking ini sedang aktif
    $wasActive = $booking->status === 'active';
    $bookId    = $booking->book_id;

    $booking->update(['status' => 'cancelled']);

    // Tambah: kalau yang dicancel aktif, lepas slot ke antrian berikutnya
    if ($wasActive) {
        $activeCount = Booking::where('book_id', $bookId)
            ->where('status', 'active')
            ->count();
        $stock = $booking->book->available_stock;

        if ($stock > $activeCount) {
            Booking::activateNextInQueue($bookId, 1);
        }
    }

        return back()->with('success', 'Booking dibatalkan.');
    }

    public function cancelLoanRequest(Book $book)
    {
        $user = Auth::user();

        $loanRequest = LoanRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->first();

        if (!$loanRequest) {
            return back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        $loanRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Pengajuan peminjaman dibatalkan.');
    }

    // Admin methods
    public function adminLoans(Request $request)
    {
        $query = BookLoan::with(['user', 'book.author']);

        if ($request->user_name) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->user_name . '%'));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(20);
        $overdueCount = BookLoan::where('status', 'overdue')->count();
        $dueTodayCount = BookLoan::whereIn('status', ['active'])
            ->whereDate('due_date', today())->count();

        return view('admin.loans.index', compact('loans', 'overdueCount', 'dueTodayCount'));
    }

    public function adminBookings(Request $request)
    {
        $query = Booking::with(['user', 'book']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function adminCancelBooking(Booking $booking)
    {
        if (!in_array($booking->status, ['waiting', 'active'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        // If was active, activate next waiting
        if ($booking->status === 'active') {
            $activeBookings = Booking::getActiveBookingsCount($booking->book_id);
            $stock = $booking->book->available_stock;
            if ($stock > $activeBookings) {
                Booking::activateNextInQueue($booking->book_id, 1);
            }
        }

        return back()->with('success', 'Booking dibatalkan!');
    }

    public function fines(Request $request)
    {
        $returnedFines = BookLoan::where('status', 'returned')
            ->where('fine_paid', false)
            ->where('fine_amount', '>', 0)
            ->sum('fine_amount');

        $overdueForFines = BookLoan::whereIn('status', ['active', 'overdue'])
            ->where('due_date', '<', today())
            ->with('book')
            ->get();

        $overdueFines = 0;
        foreach ($overdueForFines as $loan) {
            $daysLate = $loan->due_date->diffInDays(today());
            $overdueFines += $daysLate * ($loan->book->late_fee_per_day ?? 1000);
        }

        $totalFinesUnpaid = $returnedFines + $overdueFines;

        $query = BookLoan::with(['user', 'book.author'])
            ->where(function($q) {
                $q->where('fine_amount', '>', 0)
                  ->orWhere(function($q2) {
                      $q2->whereIn('status', ['active', 'overdue'])
                         ->where('due_date', '<', today());
                  });
            });

        if ($request->user_name) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->user_name . '%'));
        }

        if ($request->status === 'paid') {
            $query->where('fine_paid', true);
        } elseif ($request->status === 'unpaid') {
            $query->where(function($q) {
                $q->where('fine_paid', false);
                  //->where('fine_amount', '>', 0);
            });
        }

        $fines = $query->latest()->paginate(20);

        return view('admin.loans.fines', compact('fines', 'totalFinesUnpaid'));
    }

    public function adminRequests(Request $request)
    {
        $query = BookLoan::with(['user', 'book.author'])->latest();

        if ($request->status) $query->where('status', $request->status);
        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->overdue) $query->where('status', 'overdue');

        $loans = $query->paginate(20);
        $overdueCount = BookLoan::where('status', 'overdue')->count();
        $dueTodayCount = BookLoan::whereIn('status', ['active'])
            ->whereDate('due_date', today())->count();

        return view('admin.loans.requests', compact('loans', 'overdueCount', 'dueTodayCount'));
    }


    public function approveLoan(LoanRequest $loanRequest)
{
    try {
        DB::transaction(function () use ($loanRequest) {
            // Lock row buku — blokir proses lain baca stok bersamaan
            $book = Book::lockForUpdate()->find($loanRequest->book_id);
            $user = $loanRequest->user;

            if (!$book->isAvailable()) {
                throw new \Exception('Stok buku habis.');
            }

            $activeLoans = BookLoan::where('user_id', $user->id)
                ->whereIn('status', ['active', 'overdue'])
                ->with('book')
                ->get();

            $highRiskLoans   = $activeLoans->filter(fn($loan) => $loan->book->risk_level === 'high')->count();
            $mediumRiskLoans = $activeLoans->filter(fn($loan) => $loan->book->risk_level === 'medium')->count();
            $otherLoans      = $activeLoans->filter(fn($loan) => $loan->book->risk_level === 'low')->count();

            if ($book->risk_level === 'high' && $highRiskLoans >= 1) {
                throw new \Exception('Batas peminjaman buku risiko tinggi sudah tercapai (maks 1 buku).');
            }

            if ($book->risk_level === 'medium' && $mediumRiskLoans >= 2) {
                throw new \Exception('Batas peminjaman buku risiko sedang sudah tercapai (maks 2 buku).');
            }

            $totalActive = $highRiskLoans + $mediumRiskLoans + $otherLoans;
            if ($book->risk_level === 'low' && $totalActive >= 10) {
                throw new \Exception('Batas total peminjaman sudah tercapai (maks 10 buku).');
            }

            $loanData = [
                'loan_code'         => BookLoan::generateCode(),
                'user_id'           => $loanRequest->user_id,
                'book_id'           => $loanRequest->book_id,
                'loan_date'         => today(),
                'due_date'          => today()->addDays(7),
                'status'            => 'active',
                'loan_duration_days'=> 7,
                'total_pages'       => $book->total_pages ?? 0,
            ];

            if ($book->requiresDeposit()) {
                $loanData['deposit_amount'] = $book->deposit_amount;
                $loanData['deposit_status'] = 'pending';
                $loanData['deposit_code']   = strtoupper(substr(md5(uniqid()), 0, 8));
            }

            $loan = BookLoan::create($loanData);

            if ($book->requiresDeposit()) {
                $loanRequest->update(['status' => 'approved']);

                Notification::create([
                    'user_id' => $loanRequest->user_id,
                    'title'   => 'Deposit Diperlukan',
                    'message' => "Peminjaman buku \"{$book->title}\" memerlukan deposit Rp " . number_format($book->deposit_amount, 0, ',', '.') . ". Kode verifikasi: " . $loanData['deposit_code'] . " - Sampaikan kode ini ke admin setelah melakukan pembayaran.",
                    'type'    => 'warning',
                    'icon'    => 'currency-dollar',
                    'action_url' => route('user.loans'),
                ]);

                // Deposit: stok belum dikurangi, tunggu konfirmasi pembayaran
                return;
            }

            $book->decrement('available_stock');
            $loanRequest->update(['status' => 'approved']);

            Notification::create([
                'user_id' => $loanRequest->user_id,
                'title'   => 'Peminjaman Disetujui',
                'message' => "Peminjaman buku \"{$book->title}\" telah disetujui. Harap dikembalikan sebelum " . $loan->due_date->format('d M Y'),
                'type'    => 'success',
                'icon'    => 'check-circle',
                'action_url' => route('user.loans'),
            ]);
        });

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }

    // Flash message di luar transaction
    if ($loanRequest->fresh()->book->requiresDeposit()) {
        $depositCode = BookLoan::where('user_id', $loanRequest->user_id)
            ->where('book_id', $loanRequest->book_id)
            ->latest()->value('deposit_code');
        return back()->with('warning', 'Peminjaman disetujui! User harus membayar deposit dengan kode: ' . $depositCode);
    }

    return back()->with('success', 'Peminjaman berhasil disetujui!');
}

    public function returnLoan(Request $request, BookLoan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $returnDate = today();
        $fineAmount = 0;

        if ($returnDate->gt($loan->due_date)) {
            $daysLate = $loan->due_date->diffInDays($returnDate);
            $fineAmount = $daysLate * $loan->book->late_fee_per_day * $loan->book->fine_multiplier;
        }

        $loanData = [
            'return_date' => $returnDate,
            'status' => 'returned',
            'fine_amount' => $fineAmount,
        ];

        $depositRefunded = false;
        $depositForfeited = false;

        // ALWAYS increment stock when book is returned
        $loan->update($loanData);
        $loan->book->increment('available_stock');

        // Handle deposit refund/forfeit if applicable
        if ($loan->hasDeposit() && $loan->isDepositPaid()) {
            $bookDamaged = $request->boolean('book_damaged', false);
            $bookLost = $request->boolean('book_lost', false);

            if ($bookLost) {
                $loan->forfeitDeposit();
                $depositForfeited = true;
            } elseif ($bookDamaged) {
                $loan->forfeitDeposit();
                $depositForfeited = true;
            } else {
                $loan->refundDeposit();
                $depositRefunded = true;
            }
        }

        // Check for waiting bookings and activate them based on stock
        $activeBookings = Booking::getActiveBookingsCount($loan->book_id);
        $availableStock = $loan->book->available_stock;

        // Activate waiting bookings if stock > active bookings
        if ($availableStock > $activeBookings) {
            $slotsToActivate = $availableStock - $activeBookings;
            Booking::activateNextInQueue($loan->book_id, $slotsToActivate);
        }

        // Notifications
        if ($depositForfeited) {
            Notification::create([
                'user_id' => $loan->user_id,
                'title' => 'Deposit Tidak Dikembalikan',
                'message' => "Buku \"{$loan->book->title}\" dikembalikan dalam kondisi rusak/hilang. Deposit Rp " . number_format($loan->deposit_amount, 0, ',', '.') . " tidak dikembalikan.",
                'type' => 'error',
                'icon' => 'exclamation-triangle',
            ]);
        } elseif ($depositRefunded) {
            Notification::create([
                'user_id' => $loan->user_id,
                'title' => 'Deposit Dikembalikan',
                'message' => "Buku \"{$loan->book->title}\" dikembalikan dalam kondisi baik. Deposit Rp " . number_format($loan->deposit_amount, 0, ',', '.') . " telah dikembalikan.",
                'type' => 'success',
                'icon' => 'check-circle',
            ]);
        } elseif ($fineAmount > 0) {
            Notification::create([
                'user_id' => $loan->user_id,
                'title' => 'Denda Keterlambatan',
                'message' => "Buku \"{$loan->book->title}\" telah dikembalikan dengan denda Rp " . number_format($fineAmount, 0, ',', '.'),
                'type' => 'warning',
                'icon' => 'exclamation-circle',
            ]);
        }

        $msg = 'Buku berhasil dikembalikan!';
        if ($depositRefunded) {
            $msg .= ' Deposit telah dikembalikan.';
        } elseif ($depositForfeited) {
            $msg .= ' Deposit tidak dikembalikan (buku rusak/hilang).';
        }

        return back()->with('success', $msg);
    }

    public function updateOverdueStatus()
    {
        $overdueLoans = BookLoan::where('status', 'active')
            ->where('due_date', '<', today())
            ->get();

        foreach ($overdueLoans as $loan) {
            $loan->update(['status' => 'overdue']);
        }
    }

    public function rejectLoan(LoanRequest $loanRequest)
    {
        if ($loanRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses.');
        }
        $book = $loanRequest->book;
        $loanRequest->update(['status' => 'rejected']);
        Notification::create([
            'user_id' => $loanRequest->user_id,
            'title' => 'Peminjaman Ditolak',
            'message' => "Maaf, permintaan peminjaman buku \"{$book->title}\" telah ditolak.",
            'type' => 'error',
            'icon' => 'x-circle',
        ]);
        return back()->with('success', 'Permintaan peminjaman ditolak!');
    }

    public function payFine(BookLoan $loan)
    {
        if ($loan->fine_amount > 0 && !$loan->fine_paid) {
            $loan->update(['fine_paid' => true]);
            return back()->with('success', 'Denda berhasil ditandai lunas!');
        }
        return back()->with('error', 'Tidak ada denda yang perlu dilunasi.');
    }

    public function updateBookmark(Request $request, BookLoan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($loan->status === 'returned') {
            return response()->json(['success' => false, 'message' => 'Peminjaman sudah dikembalikan'], 400);
        }

        // Ambil nilai total pages dari loan, fallback ke book
        $maxPage = $loan->total_pages ?? $loan->book?->total_pages;

        // Jika total_pages tidak diketahui sama sekali, tolak request
        if (is_null($maxPage) || $maxPage < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Total halaman buku tidak ditemukan, tidak bisa memperbarui progres.'
            ], 422);
        }

        $request->validate([
            'current_page' => "required|integer|min:0|max:{$maxPage}",
            'notes'        => 'nullable|string|max:1000',
        ]);

        $loan->updateBookmark(
            $request->current_page,
            $request->notes
        );

        return response()->json([
            'success' => true,
            'message' => 'Bookmark diperbarui',
            'current_page' => $loan->current_page,
            'progress_percent' => $loan->progress_percent,
        ]);
    }

    public function extendLoan(BookLoan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        if ($loan->status === 'returned') {
            return back()->with('error', 'Peminjaman sudah dikembalikan.');
        }

        if (!$loan->canExtend()) {
            return back()->with('error', 'Tidak dapat memperpanjang peminjaman. Cek ketentuan perpanjangan.');
        }

        $loan->extend();

        return back()->with('success', 'Peminjaman diperpanjang 3 hari!');
    }

    public function payDeposit(Request $request, BookLoan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        if (!$loan->hasDeposit()) {
            return back()->with('error', 'Peminjaman ini tidak memerlukan deposit.');
        }

        if ($loan->isDepositPaid()) {
            return back()->with('error', 'Deposit sudah dibayarkan.');
        }

        if ($loan->status === 'returned') {
            return back()->with('error', 'Peminjaman sudah dikembalikan.');
        }

        $request->validate([
            'deposit_code' => 'required|string'
        ]);

        if (strtoupper($request->deposit_code) !== $loan->deposit_code) {
            return back()->with('error', 'Kode verifikasi deposit salah. Silakan periksa kembali.');
        }

        $loan->payDeposit();

        $loan->book->decrement('available_stock');

        Notification::create([
            'user_id' => $loan->user_id,
            'title' => 'Deposit Dikonfirmasi',
            'message' => "Deposit Rp " . number_format($loan->deposit_amount, 0, ',', '.') . " untuk buku \"{$loan->book->title}\" telah dikonfirmasi. Peminjaman aktif.",
            'type' => 'success',
            'icon' => 'check-circle',
        ]);

        return back()->with('success', 'Deposit berhasil dikonfirmasi! Peminjaman aktif.');
    }
}
