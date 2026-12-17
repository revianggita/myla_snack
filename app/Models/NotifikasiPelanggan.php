<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifikasiPelanggan extends Model
{
    use HasFactory;

    protected $table = 'notifikasi_pelanggan';

    protected $fillable = [
        'pelanggan_id',
        'judul',
        'pesan',
        'jenis',
        'pengaduan_id',
        'sudah_dibaca',
        'tanggal_notifikasi',
    ];

    protected $casts = [
        'sudah_dibaca' => 'boolean',
        'tanggal_notifikasi' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }
}
