<?php

use App\Models\ExpenseCategory;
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
        Schema::create('administrative_expences', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->decimal('amount', 12, 2);
            $table->foreignIdFor(ExpenseCategory::class, 'category_id')->constrained()->cascadeOnDelete();
            $table->enum('payment_method', ['cash', 'check', 'bank_transfer', 'credit_card']);
            $table->text('description');
            $table->date('payment_date');
            $table->string('recipient');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'paid']);
            $table->string('document_path')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('budget_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrative_expences');
    }
};
