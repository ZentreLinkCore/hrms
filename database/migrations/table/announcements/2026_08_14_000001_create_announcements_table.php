<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 100)->index();
            $table->string('importance', 50)->default('Normal')->index();
            $table->longText('content');
            $table->text('summary')->nullable();
            $table->boolean('pinned')->default(false)->index();
            $table->unsignedBigInteger('idacct')->index();
            $table->string('author_name', 150)->nullable();
            $table->string('author_role', 150)->nullable();
            $table->date('published_at')->nullable()->index();
            $table->tinyInteger('status')->default(1)->index();
            $table->timestamps();
        });

        Schema::create('announcement_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('announcement_id')->index();
            $table->unsignedBigInteger('idacct')->index();
            $table->timestamp('read_at')->useCurrent();
            $table->unique(['announcement_id', 'idacct']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_reads');
        Schema::dropIfExists('announcements');
    }
};
