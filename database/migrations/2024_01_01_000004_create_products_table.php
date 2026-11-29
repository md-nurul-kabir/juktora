<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['menswear', 'womenswear', 'kidswear']);
            $table->string('subcategory');
            $table->text('description')->nullable();
            $table->string('fabrication')->nullable();
            $table->string('gsm_range')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['category', 'subcategory']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
