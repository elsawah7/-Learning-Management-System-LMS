<?php

namespace App\Repositories;

use App\Models\Coupon;

class ApplyCouponRepository
{
    public function applyCoupon($couponName, $courseIds, $instructorIds)
    {
        try {
            //intialize response data

            $discounts = [];
            foreach ($courseIds as $key => $courseId) {
                $instructorId = $instructorIds[$key];
                // check if the coupon is valid
                $coupon = Coupon::where('coupon_name', $couponName)
                    ->where('coupon_status', 1)->first();

                if ($coupon) {
                    $discounts[] = [
                        'course_id' => $courseId,
                        'instructor_id' => $instructorId,
                        'discount' => $coupon->coupon_discount,
                        'vaildity' => $coupon->coupon_validity
                    ];
                }
            }
            return $discounts;
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
