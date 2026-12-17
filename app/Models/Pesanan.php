<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'pelanggan_id',
        'kode_pesanan',
        'tanggal_pesan',
        'tanggal_pengambilan',
        'waktu_pengambilan',
        'total_harga',
        'dp',
        'sisa_pembayaran',
        'status_pembayaran',
        'status_pesanan',
        'catatan',
        'metode_pembayaran',
    ];

    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'tanggal_pengambilan' => 'date',
        'total_harga' => 'decimal:2',
        'dp' => 'decimal:2',
        'sisa_pembayaran' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function testimoni()
    {
        return $this->hasMany(Testimoni::class, 'pesanan_id');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'pesanan_id');
    }
    public function voucherDiperoleh()
    {
        return $this->hasOne(
            VoucherPelanggan::class,
            'pesanan_id'
        );
    }
    public function voucherDigunakan()
    {
        return $this->hasOne(
            VoucherPelanggan::class,
            'pesanan_penggunaan_id'
        );
    }
}
