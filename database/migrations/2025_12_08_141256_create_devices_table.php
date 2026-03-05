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
        Schema::create('devices', function (Blueprint $table) {
         $table->id();

    $table->foreignId('student_id')
        ->constrained()
        ->cascadeOnDelete();

    // المفتاح الحقيقي للجهاز
    $table->string('device_token', 64)->nullable()->unique();

    // متى استخدم آخر مرة
    $table->timestamp('last_used_at')->nullable();

    // هل تم إلغاء الجهاز من المدرس
    $table->timestamp('revoked_at')->nullable();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
