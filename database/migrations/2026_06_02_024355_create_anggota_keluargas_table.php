<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_keluargas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('keluarga_id')
                ->constrained('keluargas') // ✔ FIX DI SINI
                ->cascadeOnDelete();

            $table->foreignId('jemaat_id')
                ->constrained('jemaats')
                ->cascadeOnDelete();

            $table->string('hubungan', 50); // kepala, istri, anak

            $table->timestamp('created_at')->useCurrent();

            $table->unique(['keluarga_id', 'jemaat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_keluargas');
    }
};