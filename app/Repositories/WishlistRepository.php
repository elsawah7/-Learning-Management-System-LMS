<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistRepository
{
    public function createWishlist($courseId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['message' => 'Unauthorized. Please log in.'], 401);
            }
            $userId = Auth::id();
            $exists = Wishlist::where('user_id', $userId)
                ->where('course_id', $courseId)
                ->exists();
            if (!$exists) {
                Wishlist::create([
                    'user_id' => $userId,
                    'course_id' => $courseId,
                ]);
                $wishlistCount = Wishlist::where('user_id', $userId)->count();
                $wishlist_course = Wishlist::where('user_id', $userId)->with('course', 'course.user')->get();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Course added to wishlist successfully.',
                    'wishlistCount' => $wishlistCount,
                    'wishlist_course' => $wishlist_course,
                ], 200);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Course is already in your wishlist.'], 409);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to add course to wishlist.', 'error' => $e->getMessage()], 500);
        }
    }
}
