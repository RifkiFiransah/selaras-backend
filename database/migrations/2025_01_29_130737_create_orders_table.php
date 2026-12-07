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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->bigInteger('subtotal');
            $table->bigInteger('shipping_cost');
            $table->bigInteger('admin_fee');
            $table->bigInteger('total');
            $table->string('snap_token')->nullable();
            $table->enum('status', ['pending', 'paid', 'shipped', 'done'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->text('address')->nullable();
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
