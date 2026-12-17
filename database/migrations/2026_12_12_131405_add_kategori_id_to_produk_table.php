<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->unsignedBigInteger('kategori_id')->nullable();
        });

        // Membuat kategori berdasarkan data kategori produk lama.
        $kategoriLama = DB::table('produk')
            ->select('kategori')
            ->whereNotNull('kategori')
            ->distinct()
            ->get();

        foreach ($kategoriLama as $item) {
            $nama = trim($item->kategori);

            if ($nama === '') {
                continue;
            }

            $kategori = DB::table('kategori')
                ->where('nama_kategori', $nama)
                ->first();

            if (!$kategori) {
                $id = DB::table('kategori')->insertGetId([
                    'nama_kategori' => $nama,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $id = $kategori->id;
            }

            DB::table('produk')
                ->where('kategori', $item->kategori)
                ->update(['kategori_id' => $id]);
        }

        Schema::table('produk', function (Blueprint $table) {
            $table->foreign('kategori_id', 'produk_kategori_fk')
                ->references('id')
                ->on('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign('produk_kategori_fk');
            $table->dropColumn('kategori_id');
        });
    }
};
