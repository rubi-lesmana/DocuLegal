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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->string('document_period_id', 15);
            $table->foreign('document_period_id')->references('id_document_period')->on('document_periods')->cascadeOnDelete();
            $table->enum('type', ['REMINDER', 'RENEWAL_PENDING']);
            $table->unsignedSmallInteger('recipients')->default(0);
            $table->timestamp('sent_at');

            $table->index(['document_period_id', 'type', 'sent_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
