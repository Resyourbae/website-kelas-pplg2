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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa');
            $table->string('foto')->nullable();
            $table->text('qoutes')->nullable();
            $table->enum('status', [
                'Murid Biasa',
                'Ketua Kelas',
                'Wakil Ketua Kelas',
                'Bendahara',
                'Sekretaris',
                'Guru',
            ])->default('Murid Biasa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
