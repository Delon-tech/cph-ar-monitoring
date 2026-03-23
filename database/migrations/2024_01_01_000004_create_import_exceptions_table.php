<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_exceptions', function (Blueprint $table) {
            $table->id();
            $table->string('source_sheet', 30);
            $table->integer('source_row')->nullable();
            $table->string('record_id', 30)->nullable();
            $table->text('raw_data')->nullable();
            $table->string('error_type', 60);
            $table->text('error_detail');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_exceptions');
    }
};
