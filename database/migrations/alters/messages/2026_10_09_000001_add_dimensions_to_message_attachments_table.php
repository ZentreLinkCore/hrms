<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Display width/height (rotation applied) of image and video attachments, sent by the
     * client that picked the media, so other clients can size it before it loads. Null for
     * files and for uploads made before this column existed.
     */
    public function up(): void
    {
        Schema::table('message_attachments', function (Blueprint $table) {
            if (!Schema::hasColumn('message_attachments', 'width')) {
                $table->unsignedInteger('width')->nullable()->after('path');
            }
            if (!Schema::hasColumn('message_attachments', 'height')) {
                $table->unsignedInteger('height')->nullable()->after('width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('message_attachments', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });
    }
};
