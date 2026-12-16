<?php

namespace App\Models;

use App\Models\PosRegisters;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static count()
 * @method static sum(string $string)
 */
class Sale extends Model
{
    use HasFactory;
    protected $fillable = [
        'reference',
        'warehouse_id',
        'customer_id',
        'user_id',
        'cash_register_id',
        'sale_type',
        'biller_id',
        'payment_method',
        // ── Before / After ─────────────────
        'subtotal',        // 👈 WAS MISSING
        'discount',
        'discount_value',
        'discount_type',
        // ───────────────────────────────────

        'total_amount',
        'payment_status',
        'status',
        'date',
    ];

    protected $casts = [
        'date'           => 'datetime',
        'subtotal'       => 'decimal:2',
        'discount'       => 'decimal:2',
        'discount_value' => 'decimal:2',
        'total_amount'   => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(PosRegisters::class,'cash_register_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Companies::class,'customer_id');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(Companies::class, 'biller_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }




    public static function generateReference(string $prefix = 'SALE'): string
    {
        $prefix = strtoupper($prefix);
        $date = now()->format('Ymd');

        if ($prefix === 'POS') {
            $start = $prefix . '-' . $date . '-';
            $sequence = static::where('reference', 'like', $start . '%')
                ->pluck('reference')
                ->map(function ($reference) use ($start) {
                    $suffix = substr($reference, strlen($start));
                    return ctype_digit($suffix) && (int) $suffix < 100000 ? (int) $suffix : 0;
                })
                ->max() ?? 0;

            do {
                $reference = $start . str_pad((string) ++$sequence, 3, '0', STR_PAD_LEFT);
            } while (static::where('reference', $reference)->exists());

            return $reference;
        }

        do {
            $reference = $prefix . '-' . $date . '-' . random_int(100000, 999999);
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }






}
