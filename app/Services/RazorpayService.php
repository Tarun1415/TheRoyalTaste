<?php

namespace App\Services;

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use RuntimeException;

class RazorpayService
{
    private function client(): Api
    {
        $keyId = config('razorpay.key_id');
        $keySecret = config('razorpay.key_secret');

        if (empty($keyId) || empty($keySecret)) {
            throw new RuntimeException('Razorpay credentials are not configured.');
        }

        return new Api($keyId, $keySecret);
    }

    public function createOrder(float $amountInInr, string $receipt, array $notes = []): array
    {
        $api = $this->client();
        $amountPaise = (int) round($amountInInr * 100);

        $razorpayOrder = $api->order->create([
            'receipt' => $receipt,
            'amount' => $amountPaise,
            'currency' => config('razorpay.currency', 'INR'),
            'notes' => $notes,
        ]);

        return [
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $amountPaise,
            'amount_inr' => round($amountInInr, 2),
            'currency' => $razorpayOrder['currency'],
            'key' => config('razorpay.key_id'),
        ];
    }

    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        try {
            $api = $this->client();
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
            ]);

            return true;
        } catch (SignatureVerificationError) {
            return false;
        }
    }
}
