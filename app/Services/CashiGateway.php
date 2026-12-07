<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CashiGateway
{
    public function ensurePayment(Order $order): Payment
    {
        $order->loadMissing('payment');

        if (
            $order->payment
            && $order->payment->status === 'pending'
            && $order->payment->qr_url
            && (! $order->payment->expires_at || $order->payment->expires_at->isFuture())
        ) {
            return $order->payment;
        }

        $response = $this->createOrder($order);

        return Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => 'QRIS',
                'transaction_id' => $response['orderId']
                    ?? $response['order_id']
                    ?? $response['merchant_order_id']
                    ?? $order->order_code,
                'amount' => $response['amount'] ?? $response['expected_net'] ?? $order->total_price,
                'status' => 'pending',
                'qr_url' => $response['qrUrl'] ?? $response['qr_url'] ?? null,
                'checkout_url' => $response['checkout_url'] ?? $response['checkoutUrl'] ?? null,
                'expires_at' => isset($response['expires_at'])
                    ? Carbon::parse($response['expires_at'])
                    : now()->addMinutes(10),
            ],
        );
    }

    public function createOrder(Order $order): array
    {
        $gatewayOrderId = $order->order_code . '-' . now()->format('YmdHis');

        $response = Http::timeout(20)
            ->acceptJson()
            ->withHeaders([
                'x-api-key' => $this->apiKey(),
            ])
            ->post($this->endpoint('/api/create-order'), [
                'amount' => (int) ceil((float) $order->total_price),
                'order_id' => $gatewayOrderId,
                'QRIS_CUSTOM' => true,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Cashi menolak pembuatan QRIS. Cek API key dan base URL.');
        }

        $payload = $response->json();

        if (! ($payload['success'] ?? false)) {
            throw new RuntimeException('QRIS Cashi belum berhasil dibuat.');
        }

        $payload['merchant_order_id'] = $gatewayOrderId;

        return $payload;
    }

    public function checkStatus(string $orderId): array
    {
        $response = Http::timeout(15)
            ->acceptJson()
            ->withHeaders([
                'x-api-key' => $this->apiKey(),
            ])
            ->get($this->endpoint('/api/check-status/' . rawurlencode($orderId)));

        if (! $response->successful()) {
            report(new RuntimeException(
                'Cashi check status gagal. HTTP '
                . $response->status()
                . ' untuk order '
                . $orderId
                . '. Response: '
                . $response->body()
            ));

            throw new RuntimeException('Status pembayaran belum bisa dicek ke Cashi.');
        }

        return $response->json() ?? [];
    }

    public function webhookSignatureIsValid(string $payload, ?string $signature): bool
    {
        $secret = config('services.cashi.webhook_secret');

        if (blank($secret)) {
            return ! app()->isProduction();
        }

        if (blank($signature)) {
            return ! app()->isProduction();
        }

        return hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }

    private function apiKey(): string
    {
        $apiKey = config('services.cashi.api_key');

        if (blank($apiKey)) {
            throw new RuntimeException('CASHI_API_KEY belum diatur di file .env.');
        }

        return $apiKey;
    }

    private function endpoint(string $path): string
    {
        return rtrim(config('services.cashi.base_url', 'https://cashi.id'), '/') . $path;
    }
}
