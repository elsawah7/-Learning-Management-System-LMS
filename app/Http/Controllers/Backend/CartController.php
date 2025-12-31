<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Services\CartService;
use Illuminate\Support\Str;

class CartController extends Controller
{
    protected $cartService;
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        return view('frontend.pages.cart.index');
    }


    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|integer|exists:courses,id',
            'quantity' => 'nullable|integer|min:1',
        ]);
        $courseId = $validated['course_id'];
        return $this->cartService->createCart($courseId, $request);
    }
    public function allCart(Request $request)
    {
        $cart = $this->cartService->allCart($request);

        $subtotal = $cart->sum(function ($item) {
            $price = $item->course->discount_price ?? $item->course->selling_price;
            return $item->quantity * ($price ?? 0);
        });

        $html = view('frontend.pages.home.partials.cart', compact('cart', 'subtotal'))->render();

        return response()->json([
            'status' => 'success',
            'html' => $html,
        ]);
    }

    public function fetchCart(Request $request)
    {
        // handle ajax request to get cart data
        $cart = $this->cartService->allCart($request);
        $guestToken = $request->cookie('guest_token') ?? Str::uuid();
        $cartItems = Cart::where('guest_token', $guestToken)->with('course', 'course.user')->get();
        // total amount discount and selling price
        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->course->discount_price ?? $item->course->selling_price;
            return $item->quantity * ($price ?? 0);
        });
        $html = view('frontend.pages.cart.partial.main', compact('cart', 'subtotal'))->render();
        
        return response()->json([
            'status' => 'success',
            'html' => $html,
        ]);
    }

    public function removeCart(Request $request)
    {
        $cartItem = Cart::find($request->id);
        if (!$cartItem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cart item not found',
            ]);
        }
        $cartItem->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Cart item removed successfully',
        ]);
    }
}
