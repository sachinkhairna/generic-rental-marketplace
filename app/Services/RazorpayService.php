<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayService
{
    protected string $baseUrl = 'https://api.razorpay.com/v1';

    public function key(): ?string
    {
        return config('services.razorpay.key');
    }

    public function secret(): ?string
    {
        return config('services.razorpay.secret');
    }

    public function webhookSecret(): ?string
    {
        return config('services.razorpay.webhook_secret');
    }

    public function isConfigured(): bool
    {
        return !empty($this->key()) && !empty($this->secret());
    }

    public function isTestMode(): bool
    {
        return str_starts_with((string) $this->key(), 'rzp_test_');
    }

    /**
     * Create a Razorpay Order (amount in INR; converted to paise for Razorpay).
     */
    public function createOrder(float $amountInr, string $receipt, array $notes = []): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Razorpay test/live API credentials are not configured in .env.');
        }

        $amountPaise = (int) round($amountInr * 100);
        if ($amountPaise < 100) {
            throw new RuntimeException('Order amount must be at least ₹1.00 (100 paise).');
        }

        $response = Http::withBasicAuth($this->key(), $this->secret())
            ->timeout(15)
            ->post("{$this->baseUrl}/orders", [
                'amount' => $amountPaise,
                'currency' => 'INR',
                'receipt' => $receipt,
                'payment_capture' => 1,
                'notes' => $notes,
            ]);

        if ($response->failed()) {
            $error = $response->json('error.description') ?? $response->body();
            throw new RuntimeException('Razorpay Order creation failed: ' . $error);
        }

        return $response->json();
    }

    /**
     * Fetch a payment from Razorpay to inspect method/status.
     */
    public function fetchPayment(string $paymentId): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $response = Http::withBasicAuth($this->key(), $this->secret())
            ->timeout(15)
            ->get("{$this->baseUrl}/payments/{$paymentId}");

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Verify Checkout.js payment signature using HMAC-SHA256.
     */
    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$orderId}|{$paymentId}", $this->secret());
        return hash_equals($expected, $signature);
    }

    /**
     * Verify incoming Razorpay Webhook signature.
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature): bool
    {
        $webhookSecret = $this->webhookSecret();
        if (empty($webhookSecret) || empty($signature)) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $webhookSecret);
        return hash_equals($expected, $signature);
    }
}
