<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 20)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->bigInteger('amount')->default(0);
            $table->string('invoice_type', 30)->nullable();
            $table->string('salesperson', 50)->nullable();
            $table->string('branch', 50)->nullable();
            $table->string('status', 20)->default('Open');
            $table->bigInteger('outstanding')->default(0);
            $table->string('aging_category', 20)->nullable();
            $table->string('risk_level', 10)->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')
                  ->on('customers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
