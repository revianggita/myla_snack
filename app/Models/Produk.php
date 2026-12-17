<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'kategori_id',
        'kategori',
        'deskripsi',
        'harga',
        'foto',
        'status',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'produk_id');
    }
    public function kategoriData()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
