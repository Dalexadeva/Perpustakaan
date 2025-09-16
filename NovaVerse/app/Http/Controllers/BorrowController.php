<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BorrowController extends Controller
{
    public function borrow(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::findOrFail($request->book_id);

        if ($book->available_quantity <= 0) {
            return response()->json(['error' => 'Book not available'], 400);
        }

        // Check if user already borrowed this book and hasn't returned it
        $existingBorrow = Borrow::where('user_id', auth()->id())
                                ->where('book_id', $request->book_id)
                                ->where('status', 'borrowed')
                                ->first();

        if ($existingBorrow) {
            return response()->json(['error' => 'You have already borrowed this book'], 400);
        }

        $borrow = Borrow::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14), // 2 weeks borrowing period
            'status' => 'borrowed',
        ]);

        // Decrease available quantity
        $book->decrement('available_quantity');

        return response()->json([
            'message' => 'Book borrowed successfully',
            'borrow' => $borrow->load('book')
        ], 201);
    }

    public function return(Request $request, $id)
    {
        $borrow = Borrow::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->where('status', 'borrowed')
                        ->firstOrFail();

        $borrow->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        // Increase available quantity
        $borrow->book->increment('available_quantity');

        return response()->json([
            'message' => 'Book returned successfully',
            'borrow' => $borrow->load('book')
        ]);
    }

    public function myBorrows()
    {
        $borrows = Borrow::where('user_id', auth()->id())
                         ->with(['book' => function ($query) {
                             $query->select('id', 'title', 'author', 'cover_image');
                         }])
                         ->latest()
                         ->get()
                         ->map(function ($borrow) {
                             return [
                                 'id' => $borrow->id,
                                 'book' => [
                                     'id' => $borrow->book->id,
                                     'title' => $borrow->book->title,
                                     'author' => $borrow->book->author,
                                     'cover_image' => $borrow->book->cover_image,
                                 ],
                                 'borrowed_at' => $borrow->borrowed_at,
                                 'due_date' => $borrow->due_date,
                                 'returned_at' => $borrow->returned_at,
                                 'status' => $borrow->status,
                             ];
                         });

        return response()->json($borrows);
    }

    public function allBorrows()
    {
        $borrows = Borrow::with(['user:id,name,email', 'book:id,title,author'])
                         ->latest()
                         ->get()
                         ->map(function ($borrow) {
                             return [
                                 'id' => $borrow->id,
                                 'user' => [
                                     'id' => $borrow->user->id,
                                     'name' => $borrow->user->name,
                                     'email' => $borrow->user->email,
                                 ],
                                 'book' => [
                                     'id' => $borrow->book->id,
                                     'title' => $borrow->book->title,
                                     'author' => $borrow->book->author,
                                 ],
                                 'borrowed_at' => $borrow->borrowed_at,
                                 'due_date' => $borrow->due_date,
                                 'returned_at' => $borrow->returned_at,
                                 'status' => $borrow->status,
                             ];
                         });

        return response()->json($borrows);
    }

    public function approve(Request $request, $id)
    {
        $borrow = Borrow::with(['book', 'user'])->findOrFail($id);

        // Update status to approved (if you want to add approval system)
        $borrow->update([
            'status' => 'borrowed',
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
        ]);

        return response()->json([
            'message' => 'Borrow approved successfully',
            'borrow' => [
                'id' => $borrow->id,
                'user' => [
                    'id' => $borrow->user->id,
                    'name' => $borrow->user->name,
                    'email' => $borrow->user->email,
                ],
                'book' => [
                    'id' => $borrow->book->id,
                    'title' => $borrow->book->title,
                    'author' => $borrow->book->author,
                ],
                'borrowed_at' => $borrow->borrowed_at,
                'due_date' => $borrow->due_date,
                'status' => $borrow->status,
            ]
        ]);
    }

    public function adminReturn(Request $request, $id)
    {
        $borrow = Borrow::with(['book', 'user'])->findOrFail($id);

        if ($borrow->status !== 'borrowed') {
            return response()->json(['error' => 'Book is not currently borrowed'], 400);
        }

        $borrow->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        // Increase available quantity
        $borrow->book->increment('available_quantity');

        return response()->json([
            'message' => 'Book returned successfully by admin',
            'borrow' => [
                'id' => $borrow->id,
                'user' => [
                    'id' => $borrow->user->id,
                    'name' => $borrow->user->name,
                    'email' => $borrow->user->email,
                ],
                'book' => [
                    'id' => $borrow->book->id,
                    'title' => $borrow->book->title,
                    'author' => $borrow->book->author,
                ],
                'borrowed_at' => $borrow->borrowed_at,
                'due_date' => $borrow->due_date,
                'returned_at' => $borrow->returned_at,
                'status' => $borrow->status,
            ]
        ]);
    }
}