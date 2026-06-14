<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PhoneVerificationController;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WalletController;

use App\Http\Controllers\Admin\WithdrawalController;








Route::post('/midtrans/notification', [PaymentController::class, 'notification']);

// Language Switcher
Route::get('/lang/{locale}', function (string $locale) {
    $supported = array_keys(config('app.supported_locales', ['en' => [], 'id' => []]));
    if (in_array($locale, $supported)) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Auth Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
});

// Email Verification
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend')->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/fetch', [BookController::class, 'publicFetch'])->name('books.fetch');
Route::get('/books/{book:slug}', [BookController::class, 'show'])->name('books.show');
Route::get('/books/{book:slug}/ebook', [BookController::class, 'viewEbook'])->name('books.ebook')->middleware('auth');

    // 2. Stream PDF — dipanggil fetch() di JS, bukan dibuka langsung
Route::get('/books/{book:slug}/ebook/stream', [BookController::class, 'streamEbook'])->name('books.ebook.stream')->middleware(['auth','signed']);




// ═══════════════════════════════════════════════
// Tambahkan ke routes/web.php
// di dalam Route::middleware('auth')->group(...)
// ═══════════════════════════════════════════════

Route::prefix('user/wallet')->name('user.wallet.')->middleware(['auth', 'verified', 'user.role'])->group(function () {

    // Halaman utama wallet
    Route::get('/', [WalletController::class, 'index'])->name('index');

    // Topup — POST form (pilih metode + nominal)
    Route::post('/topup', [WalletController::class, 'topup'])->name('topup');

    // Halaman payment detail (setelah topup)
    Route::get('/payment', [WalletController::class, 'paymentPage'])->name('payment');

    // Polling check status
    Route::get('/check-status', [WalletController::class, 'checkStatus'])->name('check-status');

    // Cancel transaksi
    Route::post('/cancel/{orderId}', [WalletController::class, 'cancel'])->name('cancel');

    // Withdraw
    Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('withdraw');
});





// User Routes (butuh email terverifikasi)
Route::middleware(['auth', 'verified', 'user.role'])->prefix('user')->name('user.')->group(function () {


    Route::get('/loans', [LoanController::class, 'myLoans'])->name('loans');
    Route::get('/loans/{loan}', [LoanController::class, 'showLoan'])->name('loan.show');
    Route::get('/loans/{loan}/print', [LoanController::class, 'printTicket'])->name('loan.print');
    Route::get('/dashboard', [LoanController::class, 'userDashboard'])->name('dashboard');
    Route::get('/wishlist', [LoanController::class, 'myWishlist'])->name('wishlist');
    Route::post('/books/{book}/wishlist', [LoanController::class, 'addToWishlist'])->name('wishlist.add');
    Route::delete('/wishlist/{wishlist}', [LoanController::class, 'removeFromWishlist'])->name('wishlist.remove');
    Route::post('/books/{book}/request', [LoanController::class, 'requestLoan'])->name('request-loan')->middleware('throttle:10,1');
    Route::delete('/books/{book}/request', [LoanController::class, 'cancelLoanRequest'])->name('loan-requests.cancel');

    Route::post('/books/{book}/book', [LoanController::class, 'bookLoan'])->name('book-loan')->middleware('throttle:10,1');
    Route::put('/loans/{loan}/bookmark', [LoanController::class, 'updateBookmark'])->name('loan.bookmark');
    Route::put('/loans/{loan}/extend', [LoanController::class, 'extendLoan'])->name('loan.extend');
    Route::post('/loans/{loan}/pay-deposit', [LoanController::class, 'payDeposit'])->name('loan.pay-deposit');
    Route::post('/loans/{loan}/pay-fine', [LoanController::class, 'payFineUser'])->name('loan.pay-fine');
    Route::get('/bookings', [LoanController::class, 'myBookings'])->name('bookings');
    Route::post('/bookings/{booking}/cancel', [LoanController::class, 'cancelBooking'])->name('booking.cancel');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::put('/profile', [HomeController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/check-username', [HomeController::class, 'checkUsername'])->name('profile.check-username');
    Route::post('/notifications/{id}/read', [HomeController::class, 'markNotificationRead'])->name('notification.read');
    Route::get('/notifications', [HomeController::class, 'notifications'])->name('notifications');

    // Phone Verification
    Route::get('/phone-verify', [PhoneVerificationController::class, 'show'])->name('phone-verify');
    Route::post('/phone-verify/send', [PhoneVerificationController::class, 'sendCode'])->name('phone-verify.send')->middleware('throttle:5,1');
    Route::post('/phone-verify/verify', [PhoneVerificationController::class, 'verify'])->name('phone-verify.verify');
    Route::post('/phone-verify/resend', [PhoneVerificationController::class, 'resend'])->name('phone-verify.resend')->middleware('throttle:5,1');

    // Review Routes
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('throttle:10,1');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/check-username', [AdminController::class, 'checkUsername'])->name('profile.check-username');

    // Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [AdminController::class, 'markNotificationRead'])->name('notification.read');

    // Books Management
    Route::get('/books/search', [BookController::class, 'adminSearch'])->name('books.search')->middleware('throttle:20,1');
    Route::resource('books', BookController::class)->except(['show']);

    // Loans Management
    Route::get('/loans', [LoanController::class, 'adminLoans'])->name('loans.index');
    Route::get('/bookings', [LoanController::class, 'adminBookings'])->name('bookings');
    Route::post('/bookings/{booking}/cancel', [LoanController::class, 'adminCancelBooking'])->name('bookings.cancel');
    Route::get('/fines', [LoanController::class, 'fines'])->name('loans.fines');
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnLoan'])->name('loans.return');
    Route::get('/loan-requests', [LoanController::class, 'adminRequests'])->name('loan-requests');
    Route::post('/loan-requests/{loanRequest}/approve', [LoanController::class, 'approveLoan'])->name('loan-requests.approve');
    Route::post('/loan-requests/{loanRequest}/reject', [LoanController::class, 'rejectLoan'])->name('loan-requests.reject');

    Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('admin.withdrawals.index');
Route::post('/withdrawals/{id}/approve', [WithdrawalController::class, 'approve']);
Route::post('/withdrawals/{id}/reject', [WithdrawalController::class, 'reject']);

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{user}/stats', [AdminController::class, 'userStats'])->name('users.stats');

    // Reviews Management
    Route::get('/reviews', [AdminController::class, 'adminReviews'])->name('reviews.index');

    // Authors, Publishers, Categories
    Route::resource('authors', AuthorController::class)->except(['show']);
    Route::resource('publishers', PublisherController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Statistics API
    Route::get('/api/chart-data', [AdminController::class, 'chartData'])->name('api.chart');
    Route::post('/loans/{loan}/pay-fine', [LoanController::class, 'payFine'])->name('loans.pay-fine');

    // Reports
    Route::get('/reports/loans', [ReportController::class, 'loans'])->name('reports.loans');
    Route::get('/reports/books', [ReportController::class, 'books'])->name('reports.books');
    Route::get('/reports/fines', [ReportController::class, 'fines'])->name('reports.fines');
    Route::get('/reports/users', [ReportController::class, 'users'])->name('reports.users');

    // Auto-expire bookings
    //
    Route::middleware(['auth', 'admin'])
    ->get('/api/expire-bookings', function() {
        $count = \App\Models\Booking::expireOldActiveBookings();
        return response()->json(['expired' => $count]);
    });









    // Review Management
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Public Authors & Publishers
Route::get('/authors', [AuthorController::class, 'publicIndex'])->name('authors.index');
Route::get('/authors/fetch', [AuthorController::class, 'publicFetch'])->name('authors.fetch');
Route::get('/publishers', [PublisherController::class, 'publicIndex'])->name('publishers.index');
Route::get('/categories', [CategoryController::class, 'publicIndex'])->name('categories.index');
Route::get('/categories/fetch', [CategoryController::class, 'publicFetch'])->name('categories.fetch');
Route::get('/categories/{category:slug}', [CategoryController::class, 'publicShow'])->name('categories.show');
