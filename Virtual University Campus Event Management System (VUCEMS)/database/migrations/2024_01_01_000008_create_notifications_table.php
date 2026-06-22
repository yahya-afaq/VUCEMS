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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // Foreign key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Notification details
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->enum('type', ['registration', 'reminder', 'announcement'])->default('announcement');
            
            $table->timestamps();

            // Index for faster queries
            $table->index(['user_id', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
