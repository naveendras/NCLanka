<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bill_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_id'); // Foreign key to bills table
            $table->string('item_name'); // Name of the item
            $table->integer('item_quantity'); // Quantity of the item
            $table->decimal('item_price', 10, 2); // Price of the item
            $table->decimal('total_price', 10, 2); // Total price for the item (quantity * price)
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('bill_id')->references('id')->on('bills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_items');
    }
};
