<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_FLOW = [
        'pending' => 'Menunggu Pembayaran',
        'diterima' => 'Diterima',
        'cuci' => 'Proses Cuci',
        'pengeringan' => 'Pengeringan',
        'selesai' => 'Selesai',
    ];

    public const STATUS_NOTIFICATION_COPY = [
        'diterima' => [
            'title' => 'Pesanan diterima',
            'message' => 'Pesanan :code untuk layanan :service sudah diterima dan siap diproses.',
        ],
        'cuci' => [
            'title' => 'Sepatu sedang dicuci',
            'message' => 'Pesanan :code sedang masuk proses cuci. Tim OneShoesOneClean sedang mengerjakannya.',
        ],
        'pengeringan' => [
            'title' => 'Masuk tahap pengeringan',
            'message' => 'Pesanan :code sudah masuk tahap pengeringan sebelum finishing.',
        ],
        'selesai' => [
            'title' => 'Pesanan selesai',
            'message' => 'Pesanan :code sudah selesai. Silakan cek detail pesanan dan foto hasil pengerjaan.',
        ],
    ];

    public const DELIVERY_METHODS = [
        'pickup' => 'Pick up',
        'drop_point' => 'Drop point',
    ];

    public const DROP_POINT_NAME = 'Mawish Coffee';

    public const DROP_POINT_ADDRESS = 'Jl. K.H. Wahid Hasyim No.2A, Kranggan, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50138';

    protected $fillable = [
        'user_id',
        'service_id',
        'quantity',
        'shoe_description',
        'shoe_photo',
        'before_clean_photo',
        'after_clean_photo',
        'delivery_method',
        'pickup_address',
        'pickup_location_url',
        'drop_point_name',
        'drop_point_address',
        'order_code',
        'status',
        'total_price',
        'payment_status',
        'estimated_completion_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total_price' => 'decimal:2',
            'estimated_completion_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(OrderNotification::class);
    }

    public function createStatusNotification(): void
    {
        $copy = self::STATUS_NOTIFICATION_COPY[$this->status] ?? null;

        if (! $copy) {
            return;
        }

        $this->loadMissing('service');

        $this->notifications()->create([
            'user_id' => $this->user_id,
            'status' => $this->status,
            'title' => $copy['title'],
            'message' => strtr($copy['message'], [
                ':code' => $this->order_code,
                ':service' => $this->serviceSummary() ?: 'laundry sepatu',
            ]),
        ]);
    }

    public function serviceSummary(): string
    {
        $this->loadMissing(['items.service', 'service']);

        if ($this->items->isNotEmpty()) {
            return $this->items
                ->map(fn (OrderItem $item) => $item->service_name ?: $item->service?->name)
                ->filter()
                ->join(', ');
        }

        return $this->service?->name ?? '-';
    }

    public function serviceSummaryWithQuantities(): string
    {
        $this->loadMissing(['items.service', 'service']);

        if ($this->items->isNotEmpty()) {
            return $this->items
                ->map(fn (OrderItem $item) => ($item->service_name ?: $item->service?->name ?: 'Layanan') . ' x' . $item->quantity)
                ->join(', ');
        }

        return ($this->service?->name ?? '-') . ' x' . ($this->quantity ?? 1);
    }

    public function totalQuantity(): int
    {
        $this->loadMissing('items');

        if ($this->items->isNotEmpty()) {
            return (int) $this->items->sum('quantity');
        }

        return (int) ($this->quantity ?? 1);
    }

    public function maxEstimatedDays(): int
    {
        $this->loadMissing(['items', 'service']);

        if ($this->items->isNotEmpty()) {
            return max(1, (int) $this->items->max('estimated_days'));
        }

        return max(1, (int) ($this->service?->estimated_days ?? 3));
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function (Builder $query) use ($keyword) {
            $query->where(function (Builder $query) use ($keyword) {
                $query->where('order_code', 'like', "%{$keyword}%")
                    ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$keyword}%"))
                    ->orWhereHas('service', fn (Builder $service) => $service->where('name', 'like', "%{$keyword}%"))
                    ->orWhereHas('items', fn (Builder $item) => $item->where('service_name', 'like', "%{$keyword}%")
                        ->orWhereHas('service', fn (Builder $service) => $service->where('name', 'like', "%{$keyword}%")));
            });
        });
    }

    public static function makeOrderCode(): string
    {
        $runningNumber = static::whereDate('created_at', today())->count() + 1;

        return 'OSC-' . now()->format('Ymd') . '-' . str_pad((string) $runningNumber, 4, '0', STR_PAD_LEFT);
    }
}