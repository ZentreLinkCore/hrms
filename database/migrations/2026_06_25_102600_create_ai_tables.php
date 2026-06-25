<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('accounts')->onDelete('cascade');
            $table->string('active_portal')->nullable();
            $table->string('active_page')->nullable();
            $table->string('active_record_id')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('ai_chat_sessions')->onDelete('cascade');
            $table->enum('sender', ['user', 'ai']);
            $table->text('text')->nullable();
            $table->json('tool_calls')->nullable();
            $table->json('rich_data')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('accounts')->onDelete('cascade');
            $table->string('tool_name');
            $table->json('arguments')->nullable();
            $table->boolean('authorized')->default(false);
            $table->string('status')->default('success'); // success, failed, error
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_audit_logs');
        Schema::dropIfExists('ai_chat_messages');
        Schema::dropIfExists('ai_chat_sessions');
    }
};
