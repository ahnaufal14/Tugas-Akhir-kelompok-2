
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();

            $table->foreignId('food_surplus_id')
                ->constrained('food_surpluses')
                ->cascadeOnDelete();

            $table->foreignId('penerima_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unsignedInteger('jumlah_klaim');
            $table->string('status_klaim')->default('pending');
            $table->timestamp('tanggal_klaim')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
