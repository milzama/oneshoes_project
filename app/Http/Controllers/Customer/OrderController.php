<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Services\CashiGateway;
use App\Services\OrderPaymentSettlement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function services(Request $request): View
    {
        $services = Service::query()
            ->when($request->search, function ($query, string $keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('customer.orders.services', compact('services'));
    }

    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['service', 'items.service', 'payment'])
            ->search($request->search)
            ->when($request->status, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = Order::STATUS_FLOW;

        return view('customer.orders.index', compact('orders', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->has('items') && $request->filled('service_id')) {
            $request->merge([
                'items' => [[
                    'service_id' => $request->input('service_id'),
                    'quantity' => $request->input('quantity', 1),
                ]],
            ]);
        }

        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'shoe_description' => ['required', 'string', 'max:1000'],
            'shoe_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY_METHODS))],
            'pickup_address' => ['nullable', 'string', 'max:700'],
            'pickup_location_url' => ['nullable', 'url', 'max:500'],
        ]);

        $photoPath = null;
        $serviceIds = collect($data['items'])->pluck('service_id')->unique()->values();
        $services = Service::whereIn('id', $serviceIds)->get()->keyBy('id');

        $items = collect($data['items'])
            ->groupBy('service_id')
            ->map(function ($rows, $serviceId) use ($services) {
                $service = $services->get((int) $serviceId);
                $quantity = (int) $rows->sum('quantity');

                return [
                    'service' => $service,
                    'quantity' => $quantity,
                    'subtotal' => (float) $service->price * $quantity,
                ];
            })
            ->values();

        $totalQuantity = (int) $items->sum('quantity');

        if ($totalQuantity > 20) {
            throw ValidationException::withMessages([
                'items' => 'Maksimal total 20 pasang sepatu per transaksi.',
            ]);
        }

        $primaryService = $items->first()['service'];
        $totalPrice = (float) $items->sum('subtotal');
        $maxEstimatedDays = max(1, (int) $items->max(fn (array $item) => $item['service']->estimated_days ?? 3));

        if (
            $data['delivery_method'] === 'pickup'
            && blank($data['pickup_address'] ?? null)
            && blank($data['pickup_location_url'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'pickup_address' => 'Untuk pick up, isi alamat rumah atau link share lokasi.',
            ]);
        }

        if ($request->hasFile('shoe_photo')) {
            $directory = public_path('uploads/orders/shoes');
            File::ensureDirectoryExists($directory);

            $file = $request->file('shoe_photo');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $fileName);
            $photoPath = 'uploads/orders/shoes/' . $fileName;
        }

        $order = DB::transaction(function () use ($request, $data, $photoPath, $items, $primaryService, $totalQuantity, $totalPrice, $maxEstimatedDays): Order {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'service_id' => $primaryService->id,
                'quantity' => $totalQuantity,
                'shoe_description' => $data['shoe_description'],
                'shoe_photo' => $photoPath,
                'delivery_method' => $data['delivery_method'],
                'pickup_address' => $data['delivery_method'] === 'pickup' ? ($data['pickup_address'] ?? null) : null,
                'pickup_location_url' => $data['delivery_method'] === 'pickup' ? ($data['pickup_location_url'] ?? null) : null,
                'drop_point_name' => $data['delivery_method'] === 'drop_point' ? Order::DROP_POINT_NAME : null,
                'drop_point_address' => $data['delivery_method'] === 'drop_point' ? Order::DROP_POINT_ADDRESS : null,
                'order_code' => Order::makeOrderCode(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'payment_status' => 'pending',
                'estimated_completion_at' => now()->addDays($maxEstimatedDays),
            ]);

            $order->items()->createMany($items->map(function (array $item) {
                $service = $item['service'];

                return [
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $service->price,
                    'subtotal' => $item['subtotal'],
                    'estimated_days' => $service->estimated_days,
                ];
            })->all());

            return $order;
        });

        return redirect()
            ->route('customer.orders.checkout', $order)
            ->with('success', 'Pesanan dibuat. Silakan lanjutkan pembayaran QRIS.');
    }

    public function checkout(Order $order, CashiGateway $cashi): View
    {
        $this->authorizeOwner($order);
        $order->load(['service', 'items.service', 'payment']);
        $payment = $order->payment;
        $cashiError = null;

        if ($order->payment_status !== 'paid') {
            try {
                $payment = $cashi->ensurePayment($order);
                $order->setRelation('payment', $payment);
            } catch (Throwable $exception) {
                report($exception);
                $cashiError = $exception->getMessage();
            }
        }

        return view('customer.orders.checkout', compact('order', 'payment', 'cashiError'));
    }

    public function pay(Order $order, CashiGateway $cashi, OrderPaymentSettlement $settlement): RedirectResponse
    {
        $this->authorizeOwner($order);
        $order->load('payment');

        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('customer.orders.show', $order)
                ->with('success', 'Pesanan ini sudah lunas.');
        }

        if (! $order->payment) {
            return back()->with('error', 'QRIS belum tersedia. Muat ulang halaman checkout.');
        }

        try {
            $status = $cashi->checkStatus($order->payment->transaction_id);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Status pembayaran belum bisa dicek. Coba lagi beberapa saat.');
        }

        $paymentStatus = strtoupper((string) ($status['status'] ?? ''));

        if (! in_array($paymentStatus, ['SETTLED', 'PAID', 'SUCCESS'], true)) {
            return back()->with('error', 'Pembayaran belum terkonfirmasi oleh Cashi.');
        }

        $settlement->markPaid($order, [
            'transaction_id' => $status['orderId'] ?? $status['order_id'] ?? $order->payment->transaction_id,
            'amount' => $status['amount'] ?? $order->payment->amount,
        ]);

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Pembayaran QRIS berhasil dikonfirmasi.');
    }

    public function show(Order $order): View
    {
        $this->authorizeOwner($order);
        $order->load(['service', 'items.service', 'payment']);
        $statuses = Order::STATUS_FLOW;

        return view('customer.orders.show', compact('order', 'statuses'));
    }

    public function receipt(Order $order): View
    {
        $this->authorizeOwner($order);
        $order->load(['user', 'service', 'items.service', 'payment']);
        $isPaid = $order->payment_status === 'paid';
        $receiptNumber = ($isPaid ? 'NOTA-' : 'INV-') . $order->created_at->format('Ymd') . '-' . $order->order_code;
        $paymentDate = $isPaid ? ($order->payment?->paid_at ?? $order->payment?->updated_at) : null;

        return view('customer.orders.receipt', compact('order', 'receiptNumber', 'isPaid', 'paymentDate'));
    }

    public function status(Order $order): JsonResponse
    {
        $this->authorizeOwner($order);

        return response()->json([
            'status' => $order->status,
            'status_label' => Order::STATUS_FLOW[$order->status] ?? $order->status,
            'payment_status' => $order->payment_status,
            'updated_at' => $order->updated_at->diffForHumans(),
        ]);
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
