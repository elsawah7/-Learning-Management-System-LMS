<?php

namespace App\Services;

use App\Repositories\ApplyCouponRepository;

class ApplyCouponService
{
    protected $couponRepository;
    public function __construct(ApplyCouponRepository $couponRepository)
    {
        $this->couponRepository = $couponRepository;
    }
    public function applyCoupon($couponName, $courseIds, $instructorIds)
    {
        return $this->couponRepository->applyCoupon($couponName, $courseIds, $instructorIds);
    }
}
