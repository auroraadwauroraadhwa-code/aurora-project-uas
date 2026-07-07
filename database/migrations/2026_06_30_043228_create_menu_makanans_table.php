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
        Schema::create('menu_makanan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kategori_id')
                  ->constrained('kategori_makanan')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->string('nama_menu');

            $table->integer('kalori');

            $table->decimal('protein', 5, 2);

            $table->decimal('karbohidrat', 5, 2);

            $table->decimal('lemak', 5, 2);

            $table->text('deskripsi')->nullable();

            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_makanan');
    }
};