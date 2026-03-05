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
        Schema::create('quiz_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quizzes_id')->constrained()->onDelete('cascade');
            $table->foreignId('units_id')->constrained()->onDelete('cascade');
            $table->timestamps();

             $table->unique(['quizzes_id', 'units_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_unit');
    }
};
