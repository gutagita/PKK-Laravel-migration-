<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class produk extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'produks';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'name',
        'description',
        'price',
        'size',
        'stock',
        'image',
    ];

    // Jika pakai timestamps (created_at, updated_at)
    public $timestamps = true;
}
