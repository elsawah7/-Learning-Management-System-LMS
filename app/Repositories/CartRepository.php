<?php

namespace App\Repositories;

use App\Models\Cart;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartRepository
{
    public function createCart($courseId, $data)
    {
        try {
            // Retrieve Or generate Token
            $guestToken = $data->cookie('guest_token') ?? Str::uuid();

            //set the guest token cookie if not already set
            if (!$data->cookie('guest_token')) {
                Cookie::queue('guest_token', $guestToken, 60 * 24 * 24 * 30);
            }
            // Check if the course already exists in the cart for the guest user
            $existingCartItem = Cart::where('guest_token', $guestToken)
                ->where('course_id', $courseId)
                ->first();
            if ($existingCartItem) {
                return response()->json(['status' => 'error', 'message' => 'Course already in your cart'], 200);
            }
            // Create a new cart item
            Cart::create([
                'guest_token' => $guestToken,
                'course_id' => $courseId,
            ]);
            return response()->json(['status' => 'success', 'message' => 'Course added to cart successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }


    public function allCart($request)
    {
        try {
            $guestToken = $request->cookie('guest_token') ?? Str::uuid();
            $cart = Cart::where('guest_token', $guestToken)->with('course', 'course.user')->get();
            return $cart;
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
