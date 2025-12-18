<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukImage extends Model
{
    use HasFactory;

    protected $table = 'produk_images';

    protected $fillable = [
        'produk_id',
        'path',
        'urutan',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    protected static function booted(): void
    {
        static::creating(function (self $image): void {
            if ($image->urutan === null) {
                $max = static::where('produk_id', $image->produk_id)->max('urutan');
                $image->urutan = is_null($max) ? 0 : ((int) $max + 1);
            }
        });
    }
}


