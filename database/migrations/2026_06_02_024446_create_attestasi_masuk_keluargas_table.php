<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attestasi_masuk_keluargas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attestasi_masuk_id')
                ->constrained('attestasi_masuks') // ✔ FIX DI SINI
                ->cascadeOnDelete();

            $table->foreignId('jemaat_id')
                ->constrained('jemaats')
                ->cascadeOnDelete();

            $table->string('hubungan', 50);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attestasi_masuk_keluargas');
    }
};