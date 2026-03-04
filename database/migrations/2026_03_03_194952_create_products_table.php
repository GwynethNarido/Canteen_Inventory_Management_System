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
  Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('product_code')->unique(); // Unique identifier
        $table->string('product_name');           // Name of the item
        $table->decimal('price', 10, 2);         // Price (e.g., 20.50)
        $table->integer('current_stock')->default(0); // Stock level
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
