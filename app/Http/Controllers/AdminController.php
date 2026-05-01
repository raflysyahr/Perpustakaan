<?php
namespace App\Http\Controllers;

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use App\Models\LoanRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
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
            'totalFinesPaid', 'totalFinesUnpaid', 'monthlyData', 'loanHistory'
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
}