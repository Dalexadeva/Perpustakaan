<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
                            ->with('book')
                            ->get();

        return response()->json($favorites);
    }

    public function toggle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $favorite = Favorite::where('user_id', auth()->id())
                           ->where('book_id', $request->book_id)
                           ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['message' => 'Removed from favorites']);
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'book_id' => $request->book_id,
            ]);
            return response()->json(['message' => 'Added to favorites']);
        }
    }
}