<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get dashboard statistics
        $totalBooks = Book::count();
        $borrowedBooks = Borrow::where('status', 'borrowed')->count();
        $activeUsers = User::where('role', 'user')->count();
        $overdueBooks = Borrow::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->count();

        // Get recent borrowings (last 10)
        $recentBorrows = Borrow::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($borrow) {
                return [
                    'id' => $borrow->id,
                    'user' => [
                        'name' => $borrow->user->name,
                        'email' => $borrow->user->email,
                    ],
                    'book' => [
                        'title' => $borrow->book->title,
                        'author' => $borrow->book->author,
                    ],
                    'borrowed_at' => $borrow->borrowed_at->toISOString(),
                    'due_date' => $borrow->due_date->toISOString(),
                    'returned_at' => $borrow->returned_at ? $borrow->returned_at->toISOString() : null,
                    'status' => $borrow->status,
                ];
            });

        return response()->json([
            'stats' => [
                'totalBooks' => $totalBooks,
                'borrowedBooks' => $borrowedBooks,
                'activeUsers' => $activeUsers,
                'overdueBooks' => $overdueBooks,
            ],
            'recentBorrows' => $recentBorrows,
        ]);
    }
}