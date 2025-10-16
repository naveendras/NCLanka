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
        Schema::table('bills', function (Blueprint $table) {
            $table->tinyInteger('type')->nullable();
            $table->tinyInteger('category')->nullable();
            $table->date('next_bill')->nullable();
            $table->decimal('next_payment', 10, 2)->nullable();
            $table->integer('installments')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_mobile')->nullable();
            $table->string('guarantor_nic')->nullable();
            $table->enum('payment_type', ['cash', 'card', 'online']);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropColumn(['type', 'next_bill', 'next_payment', 'installments']);
        });
    }
};
