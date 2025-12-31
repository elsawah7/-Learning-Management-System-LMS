<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    protected $wishlistService;
    public function __construct(WishlistService $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }
    public function index()
    {
        $userId = Auth::user()->id;
        return view('Backend.user.wishlist.index');
    }

    public function getWishlist(Request $request)
    {
        $userId = Auth::user()->id;
        if ($request->has('page')) {
            $wishlist = Wishlist::where('user_id', $userId)->with('course', 'course.user')->paginate(6);
        } else {
            $wishlist = Wishlist::where('user_id', $userId)->with('course', 'course.user')->get();
        }
        $html = view('Backend.user.section.partials.wishlist', compact('wishlist'))->render();
        return response()->json([
            'status' => 'success',
            'wishlist' => $wishlist,
            'html' => $html
        ]);
    }

    public function allWishlist()
    {
        $authResponse = auth_check_json();
        if ($authResponse) {
            return $authResponse;
        }
        $userId = Auth::user()->id;
        $wishlistItems = Wishlist::where('user_id', $userId)->with('course', 'course.user')->get();
        $html = view('frontend.pages.home.partials.wishlist', compact('wishlistItems'))->render();
        return response()->json(['status' => 'success', 'html' => $html]);
    }

    public function addToWishlist(Request $request)
    {
        $vilidated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);
        $courseId = $vilidated['course_id'];
        return $this->wishlistService->createWishlist($courseId);
    }
    public function destroy($id)
    {
        $wishlist = Wishlist::find($id);
        if ($wishlist) {
            $wishlist->delete();
            $userId = Auth::user()->id;
            $wishlistItems = Wishlist::where('user_id', $userId)->count();
            return response()->json([
                'status' => 'success',
                'message' => 'Wishlist item deleted successfully.',
                'wishlist_count' => $wishlistItems,
            ]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Wishlist item not found.'], 404);
        }
    }
}
