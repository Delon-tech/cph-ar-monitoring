<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 10)->unique()->nullable();
            $table->string('name', 150);
            $table->string('pic_name', 100)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('area', 50)->nullable();
            $table->string('customer_type', 20)->nullable();
            $table->bigInteger('credit_limit')->default(0);
            $table->string('status', 10)->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
