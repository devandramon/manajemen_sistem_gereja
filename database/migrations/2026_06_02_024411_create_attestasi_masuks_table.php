<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attestasi_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jemaat_id')
                  ->constrained('jemaats')
                  ->cascadeOnDelete();
            $table->string('dari_gereja', 150);
            $table->year('tahun');
            $table->date('tanggal_masuk');
            $table->string('nomor_surat', 50)->nullable()->unique();
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attestasi_masuks');
    }
};
