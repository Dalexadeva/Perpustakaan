<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'comment' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment->load('user')
        ], 201);
    }

    public function likeToggle(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:like,dislike',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $comment = Comment::findOrFail($id);

        $existingLike = CommentLike::where('user_id', auth()->id())
                                  ->where('comment_id', $id)
                                  ->first();

        if ($existingLike) {
            if ($existingLike->type === $request->type) {
                // Remove like/dislike
                $existingLike->delete();
                if ($request->type === 'like') {
                    $comment->decrement('likes');
                } else {
                    $comment->decrement('dislikes');
                }
            } else {
                // Change like to dislike or vice versa
                $existingLike->update(['type' => $request->type]);
                if ($request->type === 'like') {
                    $comment->increment('likes');
                    $comment->decrement('dislikes');
                } else {
                    $comment->increment('dislikes');
                    $comment->decrement('likes');
                }
            }
        } else {
            // Add new like/dislike
            CommentLike::create([
                'user_id' => auth()->id(),
                'comment_id' => $id,
                'type' => $request->type,
            ]);

            if ($request->type === 'like') {
                $comment->increment('likes');
            } else {
                $comment->increment('dislikes');
            }
        }

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment->fresh(['user', 'commentLikes'])
        ]);
    }

    public function getComments($bookId)
    {
        $comments = Comment::where('book_id', $bookId)
                          ->with(['user', 'commentLikes'])
                          ->latest()
                          ->get();

        return response()->json($comments);
    }
}