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
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('country');
    $table->string('street_address');
    $table->string('apartment')->nullable();
    $table->string('town_city');
    $table->string('postcode_zip');
    $table->string('phone');
    $table->string('email');
    $table->decimal('subtotal', 10, 2);
    $table->decimal('delivery', 10, 2);
    $table->decimal('discount', 10, 2);
    $table->decimal('total', 10, 2);
    $table->string('payment_method');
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
