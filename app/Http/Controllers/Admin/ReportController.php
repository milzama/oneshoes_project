<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredOrders($request);

        $totalOrders = (clone $query)->count();
        $totalRevenue = (clone $query)->where('payment_status', 'paid')->sum('total_price');
        $paidOrders = (clone $query)->where('payment_status', 'paid')->count();
        $pendingOrders = (clone $query)->where('payment_status', 'pending')->count();

        $orders = $query->latest()->paginate(12)->withQueryString();

        return view('admin.reports.index', compact(
            'orders',
            'totalOrders',
            'totalRevenue',
            'paidOrders',
            'pendingOrders',
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $orders = $this->filteredOrders($request)
            ->with(['user', 'service', 'items.service'])
            ->latest()
            ->get();
        $totalRevenue = $orders
            ->where('payment_status', 'paid')
            ->sum('total_price');
        $paidOrders = $orders->where('payment_status', 'paid')->count();
        $pendingOrders = $orders->where('payment_status', 'pending')->count();
        $period = $this->reportPeriod($request);

        $fileName = 'laporan-oneshoesoneclean-' . now()->format('Ymd-His') . '.csv';

        return Response::streamDownload(function () use ($orders, $totalRevenue, $paidOrders, $pendingOrders, $period) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fwrite($handle, "sep=;\r\n");

            $this->writeCsvRow($handle, ['Laporan Pesanan OneShoesOneClean']);
            $this->writeCsvRow($handle, ['Periode', $period]);
            $this->writeCsvRow($handle, ['Tanggal Export', now()->format('d/m/Y H:i')]);
            $this->writeCsvRow($handle, []);
            $this->writeCsvRow($handle, ['Ringkasan']);
            $this->writeCsvRow($handle, ['Total Pesanan', $orders->count()]);
            $this->writeCsvRow($handle, ['Pendapatan Lunas', $this->formatRupiah($totalRevenue)]);
            $this->writeCsvRow($handle, ['Pembayaran Lunas', $paidOrders]);
            $this->writeCsvRow($handle, ['Pembayaran Pending', $pendingOrders]);
            $this->writeCsvRow($handle, []);
            $this->writeCsvRow($handle, [
                'No',
                'Tanggal',
                'Kode Pesanan',
                'Pelanggan',
                'No. Telepon',
                'Layanan',
                'Jumlah',
                'Metode Penyerahan',
                'Lokasi',
                'Deskripsi Sepatu',
                'Status Pesanan',
                'Status Pembayaran',
                'Total',
            ]);

            foreach ($orders as $index => $order) {
                $deliveryLocation = $order->delivery_method === 'pickup'
                    ? trim(($order->pickup_address ?? '') . ' ' . ($order->pickup_location_url ?? ''))
                    : trim(($order->drop_point_name ?? '') . ' - ' . ($order->drop_point_address ?? ''));

                $this->writeCsvRow($handle, [
                    $index + 1,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->order_code,
                    $order->user?->name ?? '-',
                    $order->user?->phone ?? '-',
                    $order->serviceSummaryWithQuantities(),
                    $order->totalQuantity() . ' pasang',
                    Order::DELIVERY_METHODS[$order->delivery_method] ?? $order->delivery_method,
                    $deliveryLocation ?: '-',
                    $order->shoe_description ?: '-',
                    Order::STATUS_FLOW[$order->status] ?? $order->status,
                    $this->paymentStatusLabel($order->payment_status),
                    $this->formatRupiah($order->total_price),
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredOrders(Request $request): Builder
    {
        return Order::query()
            ->with(['user', 'service', 'items.service', 'payment'])
            ->when($request->date_from, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($request->date_to, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->when($request->month, fn (Builder $query, string $month) => $query->whereMonth('created_at', $month))
            ->when($request->year, fn (Builder $query, string $year) => $query->whereYear('created_at', $year));
    }

    private function writeCsvRow($handle, array $row): void
    {
        fputcsv($handle, $row, ';', '"', '\\', "\r\n");
    }

    private function formatRupiah(float|int|string|null $value): string
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }

    private function paymentStatusLabel(?string $status): string
    {
        return match ($status) {
            'paid' => 'Lunas',
            'pending' => 'Pending',
            default => $status ?: '-',
        };
    }

    private function reportPeriod(Request $request): string
    {
        if ($request->date_from || $request->date_to) {
            $from = $request->date_from ? date('d/m/Y', strtotime($request->date_from)) : 'Awal';
            $to = $request->date_to ? date('d/m/Y', strtotime($request->date_to)) : 'Akhir';

            return $from . ' - ' . $to;
        }

        if ($request->month) {
            return $this->monthName((int) $request->month) . ' ' . ($request->year ?: now()->year);
        }

        if ($request->year) {
            return 'Tahun ' . $request->year;
        }

        return 'Semua data';
    }

    private function monthName(int $month): string
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ][$month] ?? 'Semua bulan';
    }
}
