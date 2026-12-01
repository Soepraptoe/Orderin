<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('kode_pesanan', 20);
            $table->unsignedSmallInteger('nomor_meja');
            $table->unsignedInteger('total_harga');
            $table->string('status', 30)->default('menunggu_pembayaran')->index();
            $table->timestamp('kedaluwarsa_at')->nullable();
            $table->timestamp('dibayar_at')->nullable();
            $table->timestamp('siap_diambil_at')->nullable();
            $table->timestamp('dibatalkan_at')->nullable();
            $table->string('alasan_batal')->nullable();
            $table->boolean('perlu_refund')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
