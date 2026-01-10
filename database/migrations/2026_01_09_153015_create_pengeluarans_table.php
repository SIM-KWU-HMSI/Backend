<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('jenis', 30); // operasional / produksi
            $table->string('kategori', 100); // contoh: listrik, bahan baku, transport
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('jumlah'); // rupiah (tanpa koma)
            $table->string('metode_pembayaran', 50)->nullable(); // cash/transfer/e-wallet
            $table->string('bukti', 255)->nullable(); // path file bukti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
