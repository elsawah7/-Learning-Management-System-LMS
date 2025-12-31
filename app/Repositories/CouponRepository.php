<?php

namespace App\Repositories;

use App\Models\Coupon;
use GuzzleHttp\Promise\Create;

class CouponRepository
{
    public function saveCoupon($data)
    {
        return Coupon::create($data);
    }

    public function updateCoupon($data, $id)
    {
        return Coupon::where('id', $id)->update($data);
    }

    public function deleteCoupon($id)
    {
        return Coupon::where('id', $id)->delete();
    }
}
