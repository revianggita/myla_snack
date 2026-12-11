
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('pesanan_id')->nullable();
            $table->string('subjek', 150);
            $table->text('pesan');
            $table->text('tanggapan_admin')->nullable();
            $table->string('status_pengaduan', 20)->default('baru');
            $table->timestamp('tanggal_pengaduan')->useCurrent();
            $table->timestamps();

            $table->foreign('pelanggan_id', 'fk_peng_pel')
                ->references('id')
                ->on('pelanggan')
                ->onDelete('cascade');

            $table->foreign('pesanan_id', 'fk_peng_pes')
                ->references('id')
                ->on('pesanan')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
