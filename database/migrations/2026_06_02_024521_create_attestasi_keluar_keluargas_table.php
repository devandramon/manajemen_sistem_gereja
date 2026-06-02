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
        Schema::create('attestasi_keluar_keluargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attestasi_keluar_id')
                  ->constrained('attestasi_keluars')
                  ->cascadeOnDelete();
            $table->foreignId('jemaat_id')
                  ->constrained('jemaats')
                  ->cascadeOnDelete();
            $table->string('hubungan', 50);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attestasi_keluar_keluargas');
    }
};
