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
        Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('student_id')->nullable();
        $table->unsignedBigInteger('course_id')->nullable();
        $table->foreign('student_id')->references('id')->on('students')->constrained()->onDelete('cascade');
        $table->foreign('course_id')->references('id')->on('courses')->constrained()->onDelete('cascade');
        // $table->decimal('amount', 8, 2);
        $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending');
        $table->timestamp('start_date')->nullable();
        $table->timestamp('end_date')->nullable();
        $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
