<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode', 20)->unique();
            $table->enum('tipe', ['benefit', 'cost'])->default('benefit');
            $table->decimal('bobot', 12, 8)->default(0);
            $table->timestamps();
        });

        Schema::create('ahp_matriks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id_1')->constrained('kriteria')->cascadeOnDelete();
            $table->foreignId('kriteria_id_2')->constrained('kriteria')->cascadeOnDelete();
            $table->decimal('nilai', 14, 8);
            $table->timestamps();

            $table->unique(['kriteria_id_1', 'kriteria_id_2']);
        });

        Schema::create('alternatif', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatif')->cascadeOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->decimal('nilai', 14, 4);
            $table->timestamps();

            $table->unique(['alternatif_id', 'kriteria_id']);
        });

        Schema::create('hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatif')->cascadeOnDelete();
            $table->decimal('nilai_s', 18, 10)->default(0);
            $table->decimal('nilai_wp', 18, 10)->default(0);
            $table->unsignedInteger('ranking')->nullable();
            $table->timestamps();

            $table->unique('alternatif_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil');
        Schema::dropIfExists('penilaian');
        Schema::dropIfExists('alternatif');
        Schema::dropIfExists('ahp_matriks');
        Schema::dropIfExists('kriteria');
    }
};
