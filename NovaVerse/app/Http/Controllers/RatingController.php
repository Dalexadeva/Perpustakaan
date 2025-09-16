<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    public function rate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $rating = Rating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'book_id' => $request->book_id,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        return response()->json([
            'message' => 'Rating submitted successfully',
            'rating' => $rating
        ]);
    }

    public function getUserRating($bookId)
    {
        $rating = Rating::where('user_id', auth()->id())
                       ->where('book_id', $bookId)
                       ->first();

        return response()->json(['rating' => $rating ? $rating->rating : null]);
    }
}