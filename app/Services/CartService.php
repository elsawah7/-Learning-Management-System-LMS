<?php

namespace App\Services;

use App\Repositories\CartRepository;

class CartService
{
    protected $cartRepository;
    public function __construct(CartRepository $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }
    public function createCart($courseId, $request) {
        return $this->cartRepository->createCart($courseId, $request);
    }
    public function allCart($request) {
        return $this->cartRepository->allCart($request);
    } 
}
