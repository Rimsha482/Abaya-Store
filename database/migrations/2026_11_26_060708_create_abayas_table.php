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
    Schema::create('abayas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Link the abaya to a category
        $table->string('title'); // e.g. Black Pearl Emirati Abaya
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2); // e.g. 4500.00
        $table->string('fabric')->nullable(); // e.g. Korean Nida, Georgette
        $table->string('sizes')->default('52,54,56'); // Available sizes
        $table->string('image')->nullable(); // Path to the abaya image
        $table->integer('stock')->default(10);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abayas');
    }
};
