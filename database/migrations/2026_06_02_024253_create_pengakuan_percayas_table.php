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
        Schema::create('pengakuan_percayas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jemaat_id')
                  ->unique()
                  ->constrained('jemaats')
                  ->cascadeOnDelete();
            $table->date('tanggal_pengakuan');
            $table->string('gereja_pengakuan', 150);
            $table->string('pendeta', 150)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengakuan_percayas');
    }
};
