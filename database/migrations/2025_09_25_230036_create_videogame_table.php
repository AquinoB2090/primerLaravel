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
        Schema::create('videogames', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->foreignId('category_id')
          ->constrained('categories')   // apunta a la tabla categories
          ->onDelete('cascade');        // si se elimina la categoría, borra los videojuegos asociados
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videogames', function (Blueprint $table) {
            //
        });
    }
};
