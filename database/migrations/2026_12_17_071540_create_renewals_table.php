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
        Schema::create('renewals', function (Blueprint $table) {
            $table->ulid('id_renewal')->primary();
            // Kolom period yang diperpanjang
            $table->string('old_document_period_id', 12);
            $table->foreign('old_document_period_id')->references('id_document_period')->on('document_periods');
            $table->string('new_document_period_id', 12)->nullable()->unique();
            $table->foreign('new_document_period_id')->references('id_document_period')->on('document_periods');
            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'CANCELED'])->default('IN_PROGRESS');
            $table->date('date_start');
            $table->date('date_estimated');
            $table->date('completed_at')->nullable();
            $table->text('notes')->nullable();

            // Terisi otomatis oleh database. Status cancel tidak dihitung,
            // sehingga perpanjangan bisa dimulai ulang.
            $table->string('open_key', 15)->nullable()
                ->virtualAs("IF(status IN ('IN_PROGRESS','COMPLETED'), old_document_period_id, NULL)");
            $table->unique('open_key');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renewals');
    }
};
