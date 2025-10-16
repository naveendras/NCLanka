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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Item name
            $table->decimal('price', 10, 2); // Item price
            $table->integer('quantity')->default(1); // Quantity of items
            $table->date('purchase_date')->nullable(); // Date of purchase or transaction
            $table->decimal('advanced_payment', 10, 2); // Amount paid in advance
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // Customer reference
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
