<?php

namespace App\Services;

use App\Http\Requests\OrderRequest;
use App\Repositories\PaymentRepository;
use Illuminate\Http\Request;

class PaymentService
{
    protected $paymentRepository;
    public function __construct(PaymentRepository $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }
    public function processPayment($data)
    {
        switch ($data['payment_type']) {
            case 'stripe':
                return $this->paymentRepository->handlePayment($data);
                break;

            case 'paypal':
                return 'paypal payment';
                break;
            case 'razorpay':
                return 'razorpay payment';
                break;

            default:
                throw new \Exception('Unsupported Payment Type');
        }
    }
}
