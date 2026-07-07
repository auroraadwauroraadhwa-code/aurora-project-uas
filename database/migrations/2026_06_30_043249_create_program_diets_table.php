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
        Schema::create('program_diet', function (Blueprint $table) {

            $table->id();

            $table->string('nama_program');

            $table->enum('target', [
                'Turun Berat Badan',
                'Naik Berat Badan',
                'Menjaga Berat Badan'
            ]);

            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_diet');
    }
};