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
        Schema::create('ekspedisi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kurir', 20);
            $table->string('nama_kurir', 100);
            $table->enum('jenis_layanan', ['Reguler', 'Express']);
            $table->string('zona', 50);
            $table->integer('tarif_per_kg');
            $table->integer('estimasi_hari');   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekspedisi');
    }
};
