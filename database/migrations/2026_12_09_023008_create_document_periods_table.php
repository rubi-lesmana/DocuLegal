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
        Schema::create('document_periods', function (Blueprint $table) {
            $table->string('id_document_period', 12)->primary();

            $table->string('document_id', 10);
            $table->foreign('document_id')->references('id_document')->on('documents');

            $table->string('publisher_id', 7);
            $table->foreign('publisher_id')->references('id_publisher')->on('publishers');

            $table->string('certificate_no', 50)->nullable();
            $table->date('issue_date');
            $table->date('expiry_date')->nullable(); 
            $table->boolean('is_current')->default(true);

            // Terisi otomatis oleh database, tidak diisi dari aplikasi.
            $table->string('current_key', 10)->nullable()
                ->virtualAs('IF(is_current = 1, document_id, NULL)');
            $table->unique('current_key');

            $table->index(['publisher_id', 'certificate_no']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_periods');
    }
};
