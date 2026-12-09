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
        Schema::create('document_reminders', function (Blueprint $table) {
            $table->string('document_id', 10)->primary();
            $table->foreign('document_id')->references('id_document')->on('documents')->onDelete('cascade');
            $table->unsignedSmallInteger('reminder_start_days')->default(60);
            $table->unsignedSmallInteger('reminder_interval_days')->default(1);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_reminders');
    }
};
