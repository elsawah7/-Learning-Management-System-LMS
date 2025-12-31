<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyCouponRequest;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ApplyCouponService;

class CouponController extends Controller
{

    protected $couponService;
    protected $applyCouponService;

    public function __construct(CouponService   $couponService, ApplyCouponService $applyCouponService)
    {
        $this->couponService = $couponService;
        $this->applyCouponService = $applyCouponService;
    }

    public function index()
    {
        $instructor_id = Auth::user()->id;
        $coupons = Coupon::where('instructor_id', $instructor_id)->get();
        return view('backend.instructor.coupon.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.instructor.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CouponRequest $request)
    {
        $validated = $request->validated();
        $this->couponService->saveCoupon($validated);
        return redirect()->back()->with('success', 'Coupon created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $coupon = Coupon::find($id);
        return view('backend.instructor.coupon.edit', compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CouponRequest $request, string $id)
    {
        $validated = $request->validated();
        $this->couponService->updateCoupon($validated, $id);
        return redirect()->back()->with('success', 'Coupon updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->couponService->deleteCoupon($id);
        return redirect()->back()->with('success', 'Coupon deleted successfully');
    }
    public function applyCoupon(ApplyCouponRequest $request)
    {
        $validated = $request->validated();
        $couponName = $validated['coupon'];
        $courseIds = $validated['course_id'];
        $instructorIds = $validated['instructor_id'];
        $discount = $this->applyCouponService->applyCoupon($couponName, $courseIds, $instructorIds);

        // if no valid coupon found
        if (empty($discount)) {
            return response()->json(['status' => 'error', 'message' => 'No valid coupon found'], 400);
        }

        $totalDiscount = collect($discount)->sum('discount');

        //store discount in session
        session(['coupon' => $totalDiscount]);

        // return response
        return response()->json(['status' => 'success', 'message' => 'Coupon applied successfully', 'discounts' => $discount, 'totalDiscount' => $totalDiscount]);
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        session()->forget('coupon_code');
        return response()->json(['status' => 'success', 'message' => 'Coupon removed successfully']);
    }

    public function applyCouponCheckout(ApplyCouponRequest $request)
    {
        $validated = $request->validated();
        $couponName = $validated['coupon'];
        $courseIds = $validated['course_id'];
        $instructorIds = $validated['instructor_id'];
        $discount = $this->applyCouponService->applyCoupon($couponName, $courseIds, $instructorIds);

        // if no valid coupon found
        if (empty($discount)) {
            return redirect()->back()->with('error', 'No valid coupon found');
        }

        $totalDiscount = collect($discount)->sum('discount');

        //store discount and coupon code in session
        session(['coupon' => $totalDiscount, 'coupon_code' => $couponName]);

        // return response
        return redirect()->back()->with('success', 'Coupon applied successfully');
    }

    public function removeCouponCheckout()
    {
        session()->forget('coupon');
        session()->forget('coupon_code');
        return redirect()->back()->with('success', 'Coupon removed successfully');
    }
}
