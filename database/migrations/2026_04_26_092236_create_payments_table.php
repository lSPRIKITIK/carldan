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
        Schema::create('payments', function (Blueprint $table) {
            $table->id('paymentID');
            $table->foreignId('employeeID')->constrained('employees', 'EmployeeID')->cascadeOnDelete();
            $table->foreignId('orderID')->constrained('orders', 'OrderID')->cascadeOnDelete();
            $table->string('paymentType');
            $table->date('paymentDate');
            $table->decimal('totalAmount', 10, 2);
            $table->timestamps();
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
