<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserLike;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:song,album,artist',
            'item_id' => 'required|integer',
        ]);

        $like = UserLike::where('user_id', auth()->id())
            ->where('item_type', $validated['item_type'])
            ->where('item_id', $validated['item_id'])
            ->first();

        if ($like) {
            $like->delete();
            return response()->json([
                'liked' => false,
                'message' => 'Đã bỏ thích'
            ]);
        } else {
            UserLike::create([
                'user_id' => auth()->id(),
                'item_type' => $validated['item_type'],
                'item_id' => $validated['item_id'],
                'created_at' => now(),
            ]);

            return response()->json([
                'liked' => true,
                'message' => 'Đã thêm vào yêu thích'
            ]);
        }
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:song,album,artist',
            'item_id' => 'required|integer',
        ]);

        $liked = UserLike::where('user_id', auth()->id())
            ->where('item_type', $validated['item_type'])
            ->where('item_id', $validated['item_id'])
            ->exists();

        return response()->json(['liked' => $liked]);
    }
}

