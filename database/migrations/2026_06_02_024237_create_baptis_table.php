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
        Schema::create('baptis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jemaat_id')
                  ->unique() // 1:1 dengan jemaat
                  ->constrained('jemaats')
                  ->cascadeOnDelete();
            $table->date('tanggal_baptis');
            $table->string('gereja_baptis', 150);
            $table->string('pendeta_baptis', 150)->nullable();
            $table->string('nomor_sertifikat', 50)->nullable()->unique();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baptis');
    }
};
