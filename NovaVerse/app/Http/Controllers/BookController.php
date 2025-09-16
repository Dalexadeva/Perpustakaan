<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->with(['ratings', 'comments.user'])
            ->get()
            ->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'description' => $book->description,
                    'category' => $book->category,
                    'cover_image' => $book->cover_image,
                    'quantity' => $book->quantity,
                    'available_quantity' => $book->available_quantity,
                    'average_rating' => round($book->ratings_avg_rating ?? 0, 1),
                    'total_ratings' => $book->ratings_count ?? 0,
                    'created_at' => $book->created_at,
                    'updated_at' => $book->updated_at,
                ];
            });

        return response()->json($books);
    }

    public function adminIndex()
    {
        $books = Book::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->with(['ratings', 'comments.user', 'borrows'])
            ->get()
            ->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'description' => $book->description,
                    'category' => $book->category,
                    'cover_image' => $book->cover_image,
                    'quantity' => $book->quantity,
                    'available_quantity' => $book->available_quantity,
                    'average_rating' => round($book->ratings_avg_rating ?? 0, 1),
                    'total_ratings' => $book->ratings_count ?? 0,
                    'total_borrows' => $book->borrows->count(),
                    'active_borrows' => $book->borrows->where('status', 'borrowed')->count(),
                    'created_at' => $book->created_at,
                    'updated_at' => $book->updated_at,
                ];
            });

        return response()->json($books);
    }

    public function show($id)
    {
        $book = Book::with(['ratings.user', 'comments.user', 'comments.commentLikes'])
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->findOrFail($id);

        $bookData = [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'description' => $book->description,
            'category' => $book->category,
            'cover_image' => $book->cover_image,
            'quantity' => $book->quantity,
            'available_quantity' => $book->available_quantity,
            'average_rating' => round($book->ratings_avg_rating ?? 0, 1),
            'total_ratings' => $book->ratings_count ?? 0,
            'comments' => $book->comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'comment' => $comment->comment,
                    'likes' => $comment->likes,
                    'dislikes' => $comment->dislikes,
                    'created_at' => $comment->created_at,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                    ],
                ];
            }),
            'created_at' => $book->created_at,
            'updated_at' => $book->updated_at,
        ];

        return response()->json($bookData);
    }

    public function adminShow($id)
    {
        $book = Book::with(['ratings.user', 'comments.user', 'comments.commentLikes', 'borrows.user'])
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->findOrFail($id);

        $bookData = [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'description' => $book->description,
            'category' => $book->category,
            'cover_image' => $book->cover_image,
            'quantity' => $book->quantity,
            'available_quantity' => $book->available_quantity,
            'average_rating' => round($book->ratings_avg_rating ?? 0, 1),
            'total_ratings' => $book->ratings_count ?? 0,
            'comments' => $book->comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'comment' => $comment->comment,
                    'likes' => $comment->likes,
                    'dislikes' => $comment->dislikes,
                    'created_at' => $comment->created_at,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                        'email' => $comment->user->email,
                    ],
                ];
            }),
            'borrows' => $book->borrows->map(function ($borrow) {
                return [
                    'id' => $borrow->id,
                    'user' => [
                        'id' => $borrow->user->id,
                        'name' => $borrow->user->name,
                        'email' => $borrow->user->email,
                    ],
                    'borrowed_at' => $borrow->borrowed_at,
                    'due_date' => $borrow->due_date,
                    'returned_at' => $borrow->returned_at,
                    'status' => $borrow->status,
                ];
            }),
            'created_at' => $book->created_at,
            'updated_at' => $book->updated_at,
        ];

        return response()->json($bookData);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'category' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['available_quantity'] = $data['quantity'];

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        }

        $book = Book::create($data);

        return response()->json([
            'message' => 'Book created successfully',
            'book' => $book
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'category' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // Update available quantity based on quantity change
        $quantityDiff = $data['quantity'] - $book->quantity;
        $data['available_quantity'] = max(0, $book->available_quantity + $quantityDiff);

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        }

        $book->update($data);

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ]);
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Check if book is currently borrowed
        if ($book->borrows()->where('status', 'borrowed')->exists()) {
            return response()->json(['error' => 'Cannot delete book that is currently borrowed'], 400);
        }

        // Delete cover image if exists
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }
}