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

            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // e.g., RS 2000.00

            $table->string('category_name')->nullable();
            $table->string('availability_status')->default('In Stock'); // e.g., "In Stock", "Out of Stock"
            $table->string('main_image_path')->nullable();
            $table->string('usefor')->nullable();

            // Transparency Details
            $table->decimal('provider_price', 10, 2)->nullable();
            $table->decimal('gov_tax', 10, 2)->nullable();
            $table->decimal('cost_to_get', 10, 2)->nullable();
            $table->decimal('our_profit', 10, 2)->nullable();
            $table->decimal('other_charges', 10, 2)->default(0);

            // Bill History Images (Fixed Columns - assuming max 3)
            $table->string('bill_image_1_path')->nullable();


            $table->string('bill_image_2_path')->nullable();


            $table->string('bill_image_3_path')->nullable();


            // If you need more, add bill_image_4_path, bill_image_4_alt_text, etc.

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
