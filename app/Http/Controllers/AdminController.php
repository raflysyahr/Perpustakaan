<?php
namespace App\Http\Controllers;

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use App\Models\LoanRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Update overdue status
        app(LoanController::class)->updateOverdueStatus();

        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $activeLoans = BookLoan::whereIn('status', ['active', 'overdue'])->count();
        $overdueLoans = BookLoan::where('status', 'overdue')->count();
        $pendingRequests = LoanRequest::where('status', 'pending')->count();
        $bookingCount = Booking::whereIn('status', ['waiting', 'active'])->count();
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

        // Overdue alerts
        $overdueAlerts = BookLoan::with(['user', 'book'])
            ->where('status', 'overdue')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Due today alerts
        $dueTodayAlerts = BookLoan::with(['user', 'book'])
            ->where('status', 'active')
            ->whereDate('due_date', today())
            ->get();

        // Monthly chart data (last 12 months)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'count' => BookLoan::whereYear('loan_date', $month->year)
                    ->whereMonth('loan_date', $month->month)
                    ->count(),
            ];
        }

        // Recent loans
        $recentLoans = BookLoan::with(['user', 'book'])
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalUsers', 'activeLoans', 'overdueLoans',
            'pendingRequests', 'bookingCount', 'totalFinesUnpaid', 'overdueAlerts', 'dueTodayAlerts',
            'monthlyData', 'recentLoans'
        ));
    }

    public function userStats(User $user)
    {
        $totalLoans = $user->loans()->count();
        $completedLoans = $user->loans()
        ->where('status', 'returned')
        ->count();
        $returnedOnTime = $user->loans()->where('status', 'returned')
            ->whereColumn('return_date', '<=', 'due_date')->count();
        $lateReturns = $user->loans()->where('fine_amount', '>', 0)->count();
        $totalFinesPaid = $user->loans()->where('fine_paid', true)->sum('fine_amount');
        $totalFinesUnpaid = $user->loans()->where('fine_paid', false)->sum('fine_amount');

        // Monthly borrowing chart
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M'),
                'count' => $user->loans()->whereYear('loan_date', $month->year)
                    ->whereMonth('loan_date', $month->month)->count(),
            ];
        }

        $loanHistory = $user->loans()->with('book.author')->latest()->paginate(10);

        return view('admin.users.stats', compact(
            'user', 'totalLoans', 'returnedOnTime', 'lateReturns',
            'totalFinesPaid', 'totalFinesUnpaid', 'monthlyData', 'loanHistory','completedLoans'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query()->where('role', 'user');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->withCount(['loans', 'activeLoans', 'overdueLoans'])
                       ->latest()
                       ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function adminReviews(Request $request)
    {
        $query = \App\Models\Review::with(['user', 'book']);

        if ($request->search) {
            $query->whereHas('book', function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%");
            })->orWhereHas('user', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        if ($request->filter === 'flagged') {
            $query->where('is_flagged', true);
        } elseif ($request->filter === 'normal') {
            $query->where('is_flagged', false);
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function profile()
    {
        $admin = auth()->user();
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalLoans = BookLoan::count();

        return view('admin.profile', compact('admin', 'totalBooks', 'totalUsers', 'totalLoans'));
    }

    public function updateProfile(Request $request)
    {
        $admin = auth()->user();

        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'nullable|string|max:50|alpha_dash|unique:users,username,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:1024',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = $request->only(['name', 'phone', 'address']);

        if ($request->filled('username') && $request->username !== $admin->username) {
            $data['username'] = $request->username;
        }

        if ($request->hasFile('avatar')) {
            if ($admin->avatar) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return back()->with('success', msg('profil_berhasil_diperbarui'));
    }

    public function checkUsername(Request $request)
    {
        $username = $request->query('username');
        $currentAdmin = auth()->user();

        if (!$username) {
            return response()->json(['available' => false, 'message' => msg('username_diperlukan')]);
        }

        if ($username === $currentAdmin->username) {
            return response()->json(['available' => 'same', 'message' => msg('username_tidak_berubah')]);
        }

        $exists = User::where('username', $username)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? msg('username_sudah_digunakan') : msg('username_tersedia')
        ]);
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('admin.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notif = \App\Models\Notification::where('user_id', auth()->id())->findOrFail($id);
        $notif->update(['is_read' => true]);
        return back();
    }
}
