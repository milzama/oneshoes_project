<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['user', 'service', 'items.service', 'payment'])
            ->search($request->search)
            ->when($request->status, fn ($query, string $status) => $query->where('status', $status))
            ->when($request->payment_status, fn ($query, string $status) => $query->where('payment_status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $customers = User::where('role', 'pelanggan')->orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        $statuses = Order::STATUS_FLOW;

        return view('admin.orders.index', compact('orders', 'customers', 'services', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_mode' => ['required', Rule::in(['existing', 'new'])],
            'user_id' => ['exclude_unless:customer_mode,existing', 'required', 'exists:users,id'],
            'customer_name' => ['exclude_unless:customer_mode,new', 'required', 'string', 'max:120'],
            'customer_phone' => ['exclude_unless:customer_mode,new', 'nullable', 'string', 'max:30'],
            'customer_email' => ['exclude_unless:customer_mode,new', 'nullable', 'email', 'max:150', 'unique:users,email'],
            'customer_address' => ['exclude_unless:customer_mode,new', 'nullable', 'string', 'max:500'],
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'shoe_description' => ['required', 'string', 'max:1000'],
            'shoe_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY_METHODS))],
            'pickup_address' => ['nullable', 'string', 'max:700'],
            'pickup_location_url' => ['nullable', 'url', 'max:500'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUS_FLOW))],
            'payment_status' => ['nullable', Rule::in(['pending', 'paid'])],
        ]);

        $service = Service::findOrFail($data['service_id']);
        $customerId = $this->resolveOrderCustomer($data);
        $photoPath = null;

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
            $photoPath = $this->storeShoePhoto($request);
        }

        $order = DB::transaction(function () use ($customerId, $service, $data, $photoPath): Order {
            $quantity = (int) $data['quantity'];
            $subtotal = (float) $service->price * $quantity;

            $order = Order::create([
                'user_id' => $customerId,
                'service_id' => $service->id,
                'quantity' => $quantity,
                'shoe_description' => $data['shoe_description'],
                'shoe_photo' => $photoPath,
                'order_code' => Order::makeOrderCode(),
                'delivery_method' => $data['delivery_method'],
                'pickup_address' => $data['delivery_method'] === 'pickup' ? ($data['pickup_address'] ?? null) : null,
                'pickup_location_url' => $data['delivery_method'] === 'pickup' ? ($data['pickup_location_url'] ?? null) : null,
                'drop_point_name' => $data['delivery_method'] === 'drop_point' ? Order::DROP_POINT_NAME : null,
                'drop_point_address' => $data['delivery_method'] === 'drop_point' ? Order::DROP_POINT_ADDRESS : null,
                'status' => $data['status'] ?? 'pending',
                'total_price' => $subtotal,
                'payment_status' => $data['payment_status'] ?? 'pending',
                'estimated_completion_at' => now()->addDays($service->estimated_days),
            ]);

            $order->items()->create([
                'service_id' => $service->id,
                'service_name' => $service->name,
                'quantity' => $quantity,
                'unit_price' => $service->price,
                'subtotal' => $subtotal,
                'estimated_days' => $service->estimated_days,
            ]);

            return $order;
        });

        if ($order->payment_status === 'paid') {
            $this->syncPayment($order, 'success');
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Pesanan baru berhasil dibuat.');
    }

    private function resolveOrderCustomer(array $data): int
    {
        if ($data['customer_mode'] === 'existing') {
            return (int) $data['user_id'];
        }

        $customer = User::create([
            'name' => $data['customer_name'],
            'email' => blank($data['customer_email'] ?? null)
                ? $this->makeOfflineCustomerEmail($data['customer_name'])
                : $data['customer_email'],
            'password' => Str::random(16),
            'role' => 'pelanggan',
            'phone' => $data['customer_phone'] ?? null,
            'address' => $data['customer_address'] ?? null,
        ]);

        return $customer->id;
    }

    private function makeOfflineCustomerEmail(string $name): string
    {
        $slug = Str::slug($name) ?: 'pelanggan';

        do {
            $email = $slug . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5)) . '@oneshoes.local';
        } while (User::where('email', $email)->exists());

        return $email;
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'service', 'items.service', 'payment']);
        $statuses = Order::STATUS_FLOW;

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $previousStatus = $order->status;

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_FLOW))],
            'payment_status' => ['required', Rule::in(['pending', 'paid'])],
            'before_clean_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'after_clean_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($data['status'] === 'selesai') {
            $missingBefore = blank($order->before_clean_photo) && ! $request->hasFile('before_clean_photo');
            $missingAfter = blank($order->after_clean_photo) && ! $request->hasFile('after_clean_photo');

            if ($missingBefore || $missingAfter) {
                throw ValidationException::withMessages([
                    'before_clean_photo' => 'Saat status pesanan Selesai, foto sebelum dicuci dan sesudah dicuci wajib diunggah.',
                ]);
            }
        }

        $updateData = [
            'status' => $data['status'],
            'payment_status' => $data['payment_status'],
        ];

        if ($request->hasFile('before_clean_photo')) {
            $updateData['before_clean_photo'] = $this->storeCompletionPhoto($request, 'before_clean_photo');
        }

        if ($request->hasFile('after_clean_photo')) {
            $updateData['after_clean_photo'] = $this->storeCompletionPhoto($request, 'after_clean_photo');
        }

        $order->update($updateData);

        if ($previousStatus !== $order->status) {
            $order->createStatusNotification();
        }

        if ($order->payment_status === 'paid') {
            $this->syncPayment($order, 'success');
        } elseif ($order->payment) {
            $order->payment->update(['status' => 'pending']);
        }

        return back()->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function verifyPayment(Order $order): RedirectResponse
    {
        $previousStatus = $order->status;

        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'pending' ? 'diterima' : $order->status,
        ]);

        if ($previousStatus !== $order->status) {
            $order->createStatusNotification();
        }

        $this->syncPayment($order, 'success');

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    private function storeShoePhoto(Request $request): string
    {
        $directory = public_path('uploads/orders/shoes');
        File::ensureDirectoryExists($directory);

        $file = $request->file('shoe_photo');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return 'uploads/orders/shoes/' . $fileName;
    }

    private function syncPayment(Order $order, string $status): void
    {
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => 'QRIS',
                'transaction_id' => $order->payment?->transaction_id ?? 'QRIS-' . now()->format('YmdHis') . '-' . $order->id,
                'amount' => $order->payment?->amount ?? $order->total_price,
                'status' => $status,
                'paid_at' => $status === 'success' ? ($order->payment?->paid_at ?? now()) : null,
            ],
        );
    }

    private function storeCompletionPhoto(Request $request, string $field): string
    {
        $directory = public_path('uploads/orders/completion');
        File::ensureDirectoryExists($directory);

        $file = $request->file($field);
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return 'uploads/orders/completion/' . $fileName;
    }
}
