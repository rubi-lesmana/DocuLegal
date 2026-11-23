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
        Schema::create('documents', function (Blueprint $table) {
            $table->string('id_document', 10)->primary();
            $table->string('name', 255);
            $table->string('departement_id', 10);
            $table->foreign('departement_id')->references('id_departement')->on('departements')->onDelete('cascade');
            $table->boolean('original_document')->default(false);
            $table->boolean('copy_document')->default(false);
            $table->unsignedBigInteger('added_by');
            $table->foreign('added_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
