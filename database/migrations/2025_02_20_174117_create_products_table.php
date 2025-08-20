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
            $table->string('name');
            $table->string('sku')->unique();
            $table->decimal('price', 13, 2);
            $table->integer('quantity');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('category_id');
            $table->string('image_url')->nullable();
            $table->decimal('discount', 13, 2)->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->boolean('featured')->default(0);
            $table->enum('color', ['red', 'blue', 'green', 'black', 'white']);
            $table->enum('size', ['S', 'M', 'L', 'XL', 'XXL']);
            $table->timestamps();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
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
