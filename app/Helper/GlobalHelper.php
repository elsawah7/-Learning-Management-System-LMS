<?php


/* instructor  approved via admin */

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Category;
use App\Models\Wishlist;

if (!function_exists('isApprovedUser')) {
    function isApprovedUser()
    {
        $user_id = Auth::user()->id;
        return User::where('role', 'instructor')
            ->where('id', $user_id)
            ->where('status', '=', '1')->first();
    }
}

/** global use in category */


if (!function_exists('getCategories')) {
    function getCategories()
    {
        return Category::with('subcategories')->orderby('name', 'asc')->get();
    }
}


/** set a sidebar active */
if (!function_exists('setSidebar')) {
    function setSidebar(array $routes)
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return 'mm-active';
            }
        }
        return null;
    }
}


// get course category
if (!function_exists('getCourseCategories')) {
    function getCourseCategories()
    {
        return  Category::with('courses', 'courses.user', 'courses.courseGoal')->get();
    }
}

if (!function_exists('getWishlist')) {
    function getWishlist()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return Wishlist::where('user_id', $user->id)->with('course', 'course.user')->get();
        }
        return collect();
    }
}

// auth check 
function auth_check_json()
{
    if (!Auth::check()) {
        return response()->json(['status' => 'error', 'message' => 'Unauthorized. Please log in.'], 401);
    }
}
