<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_pelanggan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pelanggan_id');

            $table->string('judul', 150);
            $table->text('pesan');

            $table->string('jenis', 50)->default('pengaduan');

            $table->unsignedBigInteger('pengaduan_id')->nullable();

            $table->boolean('sudah_dibaca')->default(false);

            $table->timestamp('tanggal_notifikasi')->useCurrent();

            $table->timestamps();

            $table->foreign('pelanggan_id', 'fk_notif_pel')
                ->references('id')
                ->on('pelanggan')
                ->onDelete('cascade');

            $table->foreign('pengaduan_id', 'fk_notif_peng')
                ->references('id')
                ->on('pengaduan')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_pelanggan');
    }
};
