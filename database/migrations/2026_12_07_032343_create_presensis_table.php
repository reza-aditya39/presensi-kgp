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
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('penggunas')->onDelete('cascade');
            $table->foreignId('proyek_id')->constrained('proyeks')->onDelete('cascade');
            $table->foreignId('status_presensi_id')->constrained('status_presensis')->onDelete('cascade');
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_pulang')->nullable();
            $table->decimal('latitude', 10,8);
            $table->decimal('longitude', 11,8);
            $table->text('deskripsi')->nullable();
            $table->string('foto_bukti');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
