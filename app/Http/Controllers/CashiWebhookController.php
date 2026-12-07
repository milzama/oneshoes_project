<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\CashiGateway;
use App\Services\OrderPaymentSettlement;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CashiWebhookController extends Controller
{
    public function __invoke(Request $request, CashiGateway $cashi, OrderPaymentSettlement $settlement): Response
    {
        $payload = $request->getContent();
        $signature = $request->header('x-gateway-signature');

        if (! $cashi->webhookSignatureIsValid($payload, $signature)) {
            return response('Invalid signature', 401);
        }

        $data = json_decode($payload, true);

        if (! is_array($data)) {
            return response('Invalid payload', 400);
        }

        $orderId = data_get($data, 'data.orderId')
            ?? data_get($data, 'data.order_id')
            ?? data_get($data, 'orderId')
            ?? data_get($data, 'order_id');

        if (is_string($orderId) && str_starts_with($orderId, 'TEST-')) {
            return response('Test connection successful');
        }

        if (($data['event'] ?? null) !== 'PAYMENT_SETTLED') {
            return response('OK');
        }

        $paymentStatus = strtoupper((string) data_get($data, 'data.status'));

        if (! in_array($paymentStatus, ['SETTLED', 'PAID', 'SUCCESS'], true)) {
            return response('OK');
        }

        $order = $this->findOrder($orderId);

        if (! $order) {
            return response('Order not found', 404);
        }

        $settlement->markPaid($order, [
            'transaction_id' => $orderId,
            'amount' => data_get($data, 'data.amount'),
        ]);

        return response('OK');
    }

    private function findOrder(?string $orderId): ?Order
    {
        if (blank($orderId)) {
            return null;
        }

        $payment = Payment::query()
            ->with('order')
            ->where('transaction_id', $orderId)
            ->first();

        if ($payment?->order) {
            return $payment->order;
        }

        return Order::where('order_code', $orderId)->first();
    }
}
