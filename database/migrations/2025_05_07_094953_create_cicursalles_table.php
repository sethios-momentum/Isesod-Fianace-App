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
        Schema::create('cicursalles', function (Blueprint $table) {
            $table->id();
            $table->string("long_name");
            $table->string("abreviation");
            $table->string("slug");
            $table->string("thumbnail");
            $table->string("logo");
            $table->string("agreement_number")->nullable();
            $table->mediumText("about");
            $table->boolean("type_circursalle")->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cicursalles');
    }
};
