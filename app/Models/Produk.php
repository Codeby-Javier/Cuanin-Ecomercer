<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'diskon_persen',
        'stok',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProdukImage::class, 'produk_id')->orderBy('urutan');
    }

    public function getHargaSetelahDiskonAttribute(): int
    {
        $diskon = min(max((int) $this->diskon_persen, 0), 100);
        return (int) round($this->harga * (100 - $diskon) / 100);
    }

    protected static function booted(): void
    {
        static::creating(function (self $produk): void {
            if (empty($produk->user_id) && auth()->check()) {
                $produk->user_id = auth()->id();
            }
        });
    }
}


