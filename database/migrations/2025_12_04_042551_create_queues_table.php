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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();

            // Data pengunjung
            $table->string('nama', 100);
            $table->string('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();

            // Antrian
            $table->integer('nomor_antrian');
            $table->tinyInteger('priority')->default(0);
            // 0 = Umum, 1 = Difabel

            $table->enum('status', ['menunggu', 'dilayani', 'selesai'])
                  ->default('menunggu');

            $table->timestamp('waktu_ambil')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
