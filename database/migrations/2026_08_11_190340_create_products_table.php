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
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 10, 2);
            $table->decimal('old_price', 10, 2)->nullable(); // Purani price agar discount par ho
            $table->string('image')->nullable();
            $table->text('description')->nullable();

            // Badges & Filters (Electro Theme Specific)
            $table->enum('badge_type', ['none', 'new', 'sale'])->default('none');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_top_selling')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('status')->default(true);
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
