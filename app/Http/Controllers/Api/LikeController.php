<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Products;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggleLike(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $productId = $request->product_id;

        $like = Like::where('user_id', $user->id)->where('product_id', $productId)->first();

        if ($like) {
            $like->delete();
            $message = 'Product unliked successfully';
            $isLiked = false;
        } else {
            Like::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $message = 'Product liked successfully';
            $isLiked = true;
        }

        return response()->json([
            'message' => $message,
            'is_liked' => $isLiked
        ], 200);
    }

    public function getLikedProducts(Request $request)
    {
        $user = $request->user();
        
        $likedProductsIds = Like::where('user_id', $user->id)->pluck('product_id');
        
        $products = Products::whereIn('id', $likedProductsIds)->with('category')->get();

        return response()->json([
            'status' => 'success',
            'data' => $products
        ], 200);
    }
}
