<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use App\Models\BookLoan;
use App\Services\BadWordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\BadWordService;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        $hasReturned = BookLoan::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'returned')
            ->exists();

        if (!$hasReturned) {
            return back()->with('error', 'Anda hanya bisa review buku yang pernah dipinjam dan dikembalikan.');
        }

        $exists = Review::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah memberi review untuk buku ini.');
        }

        $badWordService = new BadWordService();
         $isFlagged = $badWordService->containsBadWord($request->review ??
     '');

$badWordService = new BadWordService();
        $isFlagged = $badWordService->containsBadWord($request->review ?? '');

        Review::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => $request->rating,
            'review' => $request->review,
            'is_flagged' => $isFlagged,
        ]);

        return back()->with('success', 'Review berhasil disimpan!');
    }

    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);
        $badWordService = new BadWordService();
        $isFlagged = $badWordService->containsBadWord($request->review ?? '');

        $review->update([
            'rating' => $request->rating,
            'review' => $request->review,
            'is_flagged' => $isFlagged,
        ]);

        return back()->with('success', 'Review berhasil diperbarui!');
    }

    public function destroy(Review $review)
    {
        if (!Auth::user()->isAdmin()) {
            return back()->with('error', 'Unauthorized.');
        }

        $review->delete();

        return back()->with('success', 'Review berhasil dihapus!');
    }
}
