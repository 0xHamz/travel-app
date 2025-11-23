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
        Schema::create('jadwal_travels', function (Blueprint $table) {
            $table->id();
            $table->string('nama_travel');
            $table->string('asal');
            $table->string('tujuan');
            $table->time('jam_berangkat');
            $table->integer('kapasitas');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_travels');
    }
};
