<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('academic_rank', [
                'professor',           // أستاذ
                'assistant_professor', // أستاذ مساعد
                'lecturer',            // مدرس
                'assistant_lecturer',  // مدرس مساعد
            ]);
            $table->enum('qualification', [
                'phd',     // دكتور
                'masters', // ماستر
            ]);
            $table->string('department')->nullable();
            $table->string('qr_url', 1000)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professors');
    }
};

