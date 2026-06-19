<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'gambar',
        'status',
    ];

    /**
     * Get the bookings for this room.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the reviews for this room.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the formatted harga.
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp. ' . number_format($this->harga, 0, ',', '.') . ' / bulan';
    }

    /**
     * Get computed fasilitas list based on room name.
     */
    public function getFasilitasListAttribute(): array
    {
        $base = ['WiFi', 'Meja Belajar', 'Lemari', 'Spring Bed'];

        if (str_contains($this->nama, 'Premium')) {
            return array_merge($base, ['AC', 'TV LED', 'Kamar Mandi Dalam', 'Kulkas Mini']);
        }

        if (str_contains($this->nama, 'Deluxe')) {
            return array_merge($base, ['AC', 'TV LED', 'Kamar Mandi Dalam']);
        }

        if (str_contains($this->nama, 'VIP') || str_contains($this->nama, 'Suite') || str_contains($this->nama, 'Studio')) {
            return array_merge($base, ['AC', 'TV LED', 'Kamar Mandi Dalam', 'Kulkas', 'Dapur']);
        }

        if (str_contains($this->nama, 'Executive')) {
            return array_merge($base, ['AC', 'TV LED', 'Kamar Mandi Dalam', 'Meja Kerja Ergonomis']);
        }

        if (str_contains($this->nama, 'Ekonomis')) {
            return array_merge($base, ['Kipas Angin']);
        }

        // Standar / default
        return array_merge($base, ['Kipas Angin']);
    }
}
