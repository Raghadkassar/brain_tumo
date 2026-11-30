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
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            
            // معلومات الصورة
            $table->string('image_path');
            $table->string('image_name');
            $table->string('original_size')->nullable();
            
            // نتائج التنبؤ
            $table->string('predicted_class');
            $table->decimal('confidence', 5, 2);
            $table->json('probabilities');
            
            // معلومات إضافية
            $table->text('analysis_details')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            
            // حالة التنبؤ
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            
            $table->timestamps();
            
            // Indexes للبحث السريع
            $table->index('predicted_class');
            $table->index('created_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};