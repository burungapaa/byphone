<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DONE = 'done';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Pembayaran',
        self::STATUS_PAID => 'Sudah Dibayar',
        self::STATUS_SHIPPED => 'Dikirim',
        self::STATUS_DONE => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    public const PAYMENT_METHODS = [
        'bank_transfer_bca' => 'Transfer Bank BCA',
        'bank_transfer_mandiri' => 'Transfer Bank Mandiri',
        'qris' => 'QRIS Instant',
        'virtual_account' => 'Virtual Account (BRI / BNI)',
        'cicilan_0' => 'Cicilan 0% Kartu Kredit (12 Bulan)',
        'cod' => 'Bayar di Tempat (COD Jakarta & Sekitar)',
    ];

    protected $fillable = [
        'user_id',
        'order_code',
        'total_price',
        'status',
        'address',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'order_code' => 'string',
            'total_price' => 'integer',
            'status' => 'string',
            'address' => 'string',
            'payment_method' => 'string',
            'notes' => 'string',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function formattedTotal(): string
    {
        return Product::formatRupiah((int) $this->total_price);
    }

    public static function generateOrderCode(): string
    {
        $datePrefix = now()->format('Ymd');
        $randomSuffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        return "BYP-{$datePrefix}-{$randomSuffix}";
    }
}
