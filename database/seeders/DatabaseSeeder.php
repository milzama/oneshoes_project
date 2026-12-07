<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@oneshoesoneclean.test'],
            [
                'name' => 'Admin OneShoesOneClean',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200001111',
                'address' => 'Jl. Startup Laundry No. 1',
                'email_verified_at' => now(),
            ],
        );

        $customers = collect([
            ['name' => 'Milzama Putri', 'email' => 'milzama@example.test', 'phone' => '081234567890'],
            ['name' => 'Raka Mahendra', 'email' => 'raka@example.test', 'phone' => '082233445566'],
            ['name' => 'Nadia Safira', 'email' => 'nadia@example.test', 'phone' => '083344556677'],
        ])->map(function (array $customer) {
            return User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => Hash::make('password'),
                    'role' => 'pelanggan',
                    'phone' => $customer['phone'],
                    'address' => 'Area layanan OneShoesOneClean',
                    'email_verified_at' => now(),
                ],
            );
        });

        $services = collect([
            [
                'name' => 'Deep Clean Sneakers',
                'description' => 'Pembersihan menyeluruh untuk sneakers harian, outsole, midsole, upper, dan insole.',
                'price' => 45000,
                'estimated_days' => 3,
            ],
            [
                'name' => 'Premium Suede Care',
                'description' => 'Perawatan lembut untuk bahan suede dan nubuck dengan sikat khusus.',
                'price' => 65000,
                'estimated_days' => 2,
            ],
            [
                'name' => 'Whitening Treatment',
                'description' => 'Perawatan noda kuning dan kusam pada sepatu putih agar kembali cerah.',
                'price' => 55000,
                'estimated_days' => 2,
            ],
            [
                'name' => 'Express Clean',
                'description' => 'Cuci cepat untuk sepatu yang perlu dipakai kembali dalam waktu singkat.',
                'price' => 35000,
                'estimated_days' => 1,
            ],
        ])->map(fn (array $service) => Service::updateOrCreate(['name' => $service['name']], $service));

        $statuses = ['diterima', 'cuci', 'pengeringan', 'selesai'];

        $customers->each(function (User $customer, int $index) use ($services, $statuses) {
            $service = $services[$index % $services->count()];
            $status = $statuses[$index % count($statuses)];
            $isPaid = $index !== 1;

            $order = Order::updateOrCreate(
                ['order_code' => 'OSC-' . now()->format('Ymd') . '-D' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $customer->id,
                    'service_id' => $service->id,
                    'quantity' => $index + 1,
                    'shoe_description' => match ($index) {
                        0 => 'Sepatu sneakers putih, noda di midsole dan outsole cukup tebal.',
                        1 => 'Sepatu suede cokelat, bagian upper berdebu dan perlu perawatan halus.',
                        default => 'Sepatu harian, bagian insole bau dan outsole kotor setelah dipakai hujan.',
                    },
                    'delivery_method' => $index === 1 ? 'pickup' : 'drop_point',
                    'pickup_address' => $index === 1 ? 'Jl. Pandanaran, Semarang Tengah, Kota Semarang' : null,
                    'pickup_location_url' => $index === 1 ? 'https://maps.google.com/?q=Semarang+Tengah' : null,
                    'drop_point_name' => $index === 1 ? null : Order::DROP_POINT_NAME,
                    'drop_point_address' => $index === 1 ? null : Order::DROP_POINT_ADDRESS,
                    'status' => $status,
                    'total_price' => $service->price * ($index + 1),
                    'payment_status' => $isPaid ? 'paid' : 'pending',
                    'estimated_completion_at' => now()->addDays($service->estimated_days),
                ],
            );

            if ($isPaid) {
                Payment::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'method' => 'QRIS',
                        'transaction_id' => 'QRIS-SEED-' . $order->id,
                        'status' => 'success',
                    ],
                );
            }
        });

    }
}
