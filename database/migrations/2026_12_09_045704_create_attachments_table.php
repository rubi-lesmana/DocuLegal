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
        Schema::create('attachments', function (Blueprint $table) {
            $table->ulid('id_attachment')->primary();
            $table->string('document_period_id', 12);
            $table->foreign('document_period_id')->references('id_document_period')->on('document_periods');
            $table->string('file_name', 255);
            $table->string('file_path', 255);
            $table->string('file_type', 50);
            $table->unsignedBigInteger('file_size');
            $table->string('uploaded_by', 50);
            $table->timestamp('uploaded_at')->useCurrent();
            $table->softDeletes();

            $table->index(['document_period_id', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
