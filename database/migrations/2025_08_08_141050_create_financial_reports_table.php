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
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('period_start');
            $table->date('period_end');
            $table->foreignId('generated_by')->constrained('users');
            $table->enum('type', ['annuel', 'trimestriel', 'mensuel', 'spécial']);
            $table->string('file_path');
            $table->json('parameters')->nullable(); // Paramètres du rapport
            $table->enum('status', ['generating', 'ready', 'published', 'archived']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
    }
};
