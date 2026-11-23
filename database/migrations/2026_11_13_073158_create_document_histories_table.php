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
        Schema::create('document_histories', function (Blueprint $table) {
            $table->id();
            $table->string('document_id', 10);
            $table->foreign('document_id')->references('id_document')->on('documents')->onDelete('cascade');
            $table->integer('line_no');
            $table->timestamp('transaction_date')->nullable();
            $table->string('issuer', 50)->nullable();
            $table->string('certificate_number', 50)->nullable();
            $table->date('document_date')->nullable();
            $table->smallInteger('validity_period')->nullable();
            $table->enum('validity_unit', ['Day', 'Week', 'Month', 'Year'])->nullable();
            $table->date('due_date')->nullable();
            $table->date('reminder')->nullable();
            $table->date('date_process')->nullable();
            $table->date('date_estimate')->nullable();
            $table->integer('status')->default(0);
            $table->unsignedBigInteger('changed_by');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_histories');
    }
};
