<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_LABELS = [
        'antrian' => 'Antrian',
        'dicuci' => 'Dicuci',
        'disetrika' => 'Disetrika',
        'siap_diambil' => 'Siap Diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_BADGES = [
        'antrian' => 'secondary',
        'dicuci' => 'info',
        'disetrika' => 'primary',
        'siap_diambil' => 'warning',
        'selesai' => 'success',
        'dibatalkan' => 'danger',
    ];

    public const PAYMENT_STATUS_LABELS = [
        'belum_bayar' => 'Belum Bayar',
        'lunas' => 'Lunas',
    ];

    public const PAYMENT_METHOD_LABELS = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer Bank',
        'qris' => 'QRIS',
    ];

    protected $fillable = [
        'invoice_code',
        'customer_id',
        'cashier_id',
        'order_date',
        'estimated_done_date',
        'status',
        'payment_status',
        'payment_method',
        'discount',
        'total_amount',
        'paid_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'estimated_done_date' => 'date',
            'discount' => 'integer',
            'total_amount' => 'integer',
            'paid_amount' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->latest();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'secondary';
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHOD_LABELS[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    public static function generateInvoiceCode(): string
    {
        $prefix = 'LND-' . now()->format('Ymd') . '-';
        $lastOrder = self::where('invoice_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastOrder) {
            $lastSequence = (int) substr($lastOrder->invoice_code, -3);
            $nextNumber = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
