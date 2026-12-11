
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimoni', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('pesanan_id')->nullable();
            $table->integer('rating');
            $table->text('komentar')->nullable();
            $table->timestamp('tanggal_testimoni')->useCurrent();
            $table->timestamps();

            $table->foreign('pelanggan_id', 'fk_tes_pel')
                ->references('id')
                ->on('pelanggan')
                ->onDelete('cascade');

            $table->foreign('pesanan_id', 'fk_tes_pes')
                ->references('id')
                ->on('pesanan')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};
