<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherPelanggan extends Model
{
    use HasFactory;

    protected $table = 'voucher_pelanggan';

    protected $fillable = [
        'pelanggan_id',
        'pesanan_id',
        'kode_voucher',
        'nominal_diskon',
        'minimal_belanja',
        'status',
        'pesanan_penggunaan_id',
        'tanggal_kedaluwarsa',
        'tanggal_digunakan',
    ];

    protected $casts = [
        'nominal_diskon' => 'decimal:2',
        'minimal_belanja' => 'decimal:2',
        'tanggal_kedaluwarsa' => 'datetime',
        'tanggal_digunakan' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function pesananPenggunaan()
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanan_penggunaan_id'
        );
    }
}
