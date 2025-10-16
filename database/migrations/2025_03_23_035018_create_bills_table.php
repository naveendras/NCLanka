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
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->string('bill_number')->unique(); // Unique bill number
        $table->unsignedBigInteger('customer_id'); // Foreign key to customers table
        $table->decimal('total_price', 10, 2); // Total price of the bill
        $table->decimal('advance_payment', 10, 2); // Advance payment
        $table->decimal('balance', 10, 2); // Remaining balance
        $table->timestamps();

        // Foreign key constraint
        $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
