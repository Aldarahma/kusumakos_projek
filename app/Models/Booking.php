<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'room_id',
        'check_in_date',
        'duration',
        'total_price',
        'payment_method',
        'payment_proof',
        'status',
    ];

    /**
     * Generate a unique invoice number.
     */
    public static function generateInvoiceNumber(): string
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $seq = $last ? ((int) substr($last->invoice_number, -4)) + 1 : 1;

        return 'INV/' . $date . '/' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get formatted invoice number for display.
     */
    public function getInvoiceFormatAttribute(): string
    {
        return $this->invoice_number ?? 'INV/' . $this->created_at->format('Ymd') . '/' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the user that owns this booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the room that owns this booking.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the formatted total price.
     */
    public function getTotalPriceFormatAttribute(): string
    {
        return 'Rp. ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Get the payment proof URL.
     */
    public function getPaymentProofUrlAttribute(): ?string
    {
        if (!$this->payment_proof) {
            return null;
        }
        return asset('storage/' . $this->payment_proof);
    }
}
