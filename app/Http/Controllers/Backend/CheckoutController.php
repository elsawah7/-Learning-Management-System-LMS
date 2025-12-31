<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $guestToken =  $request->cookie('guest_token') ?? Str::uuid();
        $cart = Cart::where('guest_token', $guestToken)->with('course', 'course.user')->get();

        //calculate total
        $total = $cart->sum(function ($item) {
            $price = $item->course->discount_price ?? $item->course->selling_price;
            return $item->quantity * ($price ?? 0);
        });
        $user = Auth::user();
        return view('frontend.pages.checkout.index', compact('cart', 'total', 'user'));
    }
}
