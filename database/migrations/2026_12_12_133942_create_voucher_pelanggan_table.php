<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voucher_pelanggan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('pesanan_id');

            $table->string('kode_voucher', 50)
                ->unique('vp_kode_uq');

            $table->decimal('nominal_diskon', 12, 2)
                ->default(50000);

            $table->decimal('minimal_belanja', 12, 2)
                ->default(500000);

            $table->string('status', 20)
                ->default('tersedia');

            $table->unsignedBigInteger('pesanan_penggunaan_id')
                ->nullable();

            $table->timestamp('tanggal_kedaluwarsa')->nullable();
            $table->timestamp('tanggal_digunakan')->nullable();

            $table->timestamps();

            // Satu pesanan hanya menghasilkan satu voucher
            $table->unique('pesanan_id', 'vp_pesanan_uq');

            $table->foreign('pelanggan_id', 'vp_pelanggan_fk')
                ->references('id')
                ->on('pelanggan')
                ->onDelete('cascade');

            $table->foreign('pesanan_id', 'vp_pesanan_fk')
                ->references('id')
                ->on('pesanan')
                ->onDelete('cascade');

            $table->foreign(
                'pesanan_penggunaan_id',
                'vp_penggunaan_fk'
            )
                ->references('id')
                ->on('pesanan')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_pelanggan');
    }
};
