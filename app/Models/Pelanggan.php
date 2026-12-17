<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'user_id',
        'nama',
        'no_telepon',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id');
    }

    public function testimoni()
    {
        return $this->hasMany(Testimoni::class, 'pelanggan_id');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'pelanggan_id');
    }
    public function voucher()
    {
        return $this->hasMany(
            VoucherPelanggan::class,
            'pelanggan_id'
        );
    }
    public function notifikasi()
    {
        return $this->hasMany(
            NotifikasiPelanggan::class,
            'pelanggan_id'
        );
    }
}
