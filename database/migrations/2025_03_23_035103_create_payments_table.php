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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('bill_id'); // Foreign key to bills table
        $table->decimal('amount', 10, 2); // Payment amount
        $table->string('payment_type')->default('balance'); // Payment type (advance or balance)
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
        Schema::dropIfExists('payments');
    }
};
