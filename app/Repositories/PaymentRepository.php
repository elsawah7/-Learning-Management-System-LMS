<?php

namespace App\Repositories;

use App\Models\Stripe as StripeModel;
use Stripe\StripeClient;

class PaymentRepository
{
    public function handlePayment($data)
    {
        // Get Stripe secret key from config or database
        $stripeSecretKey = config('stripe.stripe_sk');

        // If not in config, get from database
        if (empty($stripeSecretKey)) {
            $stripeConfig = StripeModel::first();
            if (!$stripeConfig || empty($stripeConfig->secret_key)) {
                throw new \Exception('Stripe secret key is not configured. Please configure it in the admin settings.');
            }
            $stripeSecretKey = $stripeConfig->secret_key;
        }

        $stripe = new StripeClient($stripeSecretKey);
        //prepare line item for stripe checkout
        $lineItems = [];
        foreach ($data['course_id'] as $index => $courseId) {
            // Convert image path to full URL if it's a relative path
            $imageUrl = $data['course_image'][$index];
            if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                $imageUrl = asset($imageUrl);
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $data['course_name'][$index],
                        'images' => [$imageUrl], // Stripe expects an array of image URLs
                    ],
                    'unit_amount' => (int) ($data['course_price'][$index] * 100) // Convert to cents
                ],
                'quantity' => 1,
            ];
        }
        // create stripe checkout session

        $session = $stripe->checkout->sessions->create([
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.cancelled'),
            'customer_email' => $data['email'],
        ]);
        return redirect($session->url);
    }
}
