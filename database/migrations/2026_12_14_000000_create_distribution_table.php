<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('claim_id')
                ->unique()
                ->constrained('claims')
                ->cascadeOnDelete();

            $table->date('tanggal_penyaluran');
            $table->string('bukti_foto');
            $table->string('penerima_akhir');
            $table->text('catatan')->nullable();
            $table->string('status')->default('pending'); // pending | completed

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
