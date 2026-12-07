<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderPaymentSettlement
{
    public function markPaid(Order $order, array $paymentData = []): void
    {
        DB::transaction(function () use ($order, $paymentData) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->status;
            $nextStatus = $lockedOrder->status === 'pending' ? 'diterima' : $lockedOrder->status;
            $paidAt = now();

            $lockedOrder->payment()->updateOrCreate(
                ['order_id' => $lockedOrder->id],
                [
                    'method' => 'QRIS',
                    'transaction_id' => $paymentData['transaction_id'] ?? $lockedOrder->payment?->transaction_id ?? $lockedOrder->order_code,
                    'amount' => $paymentData['amount'] ?? $lockedOrder->payment?->amount ?? $lockedOrder->total_price,
                    'status' => 'success',
                    'qr_url' => $lockedOrder->payment?->qr_url,
                    'checkout_url' => $lockedOrder->payment?->checkout_url,
                    'expires_at' => $lockedOrder->payment?->expires_at,
                    'paid_at' => $lockedOrder->payment?->paid_at ?? $paidAt,
                ],
            );

            $lockedOrder->update([
                'payment_status' => 'paid',
                'status' => $nextStatus,
            ]);

            if ($previousStatus !== $nextStatus) {
                $lockedOrder->createStatusNotification();
            }
        });
    }
}
