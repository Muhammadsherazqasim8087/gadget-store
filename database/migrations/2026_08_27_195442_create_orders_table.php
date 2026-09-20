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
        Schema::create('orders', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->onDelete('cascade');
                    $table->string('first_name');
                    $table->string('last_name');
                    $table->string('company')->nullable();
                    $table->text('address');
                    $table->string('city');
                    $table->string('country');
                    $table->string('zip');
                    $table->string('phone');
                    $table->string('email');
                    $table->text('order_notes')->nullable();
                    $table->decimal('total_price', 10, 2);
                    $table->string('payment_method')->default('cod');
                    $table->string('status')->default('pending');
                    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
