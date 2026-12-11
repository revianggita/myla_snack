
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->string('kode_pesanan', 30)->unique('pes_kode_uq');
            $table->timestamp('tanggal_pesan');
            $table->date('tanggal_pengambilan')->nullable();
            $table->string('waktu_pengambilan', 20)->nullable();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('dp', 12, 2)->default(0);
            $table->decimal('sisa_pembayaran', 12, 2)->default(0);
            $table->string('status_pembayaran', 30)->default('belum_bayar');
            $table->string('status_pesanan', 30)->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('pelanggan_id', 'fk_pes_pel')
                ->references('id')
                ->on('pelanggan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};

