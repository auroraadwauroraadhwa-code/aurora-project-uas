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
        Schema::create('program_menu', function (Blueprint $table) {
            $table->id();

            $table->foreignId('program_diet_id')
                ->constrained('program_diet')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('menu_makanan_id')
                ->constrained('menu_makanan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_menu');
    }
};