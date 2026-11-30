<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nama',
        'harga',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            $product->uuid = (string) Str::uuid();
        });
    }

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }
}