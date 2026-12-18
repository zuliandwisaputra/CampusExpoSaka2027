<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pesan anonim dari pengunjung (seperti NGL). Sengaja tidak ada kolom nama, email, IP, atau user agent:
 * yang disimpan hanya isi pesan dan waktunya, supaya pengirim benar-benar anonim.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_anonim', function (Blueprint $table) {
            $table->id();
            $table->text('isi');
            $table->boolean('penting')->default(false);
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
            $table->index(['dibaca_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_anonim');
    }
};
