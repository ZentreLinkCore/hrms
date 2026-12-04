<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * A random public id per message for shared message links (`/messages/link/{uuid}`), so a link carries no
 * sequential id: it reveals nothing about other messages and cannot be guessed from a nearby one.
 * New rows get theirs from the Message model; existing rows are filled here with random (v4) UUIDs.
 * Nullable only because rows written outside Eloquent have none until something gives them one.
 */
return new class extends Migration
{
    private const BATCH = 1000;

    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'uuid')) {
                $table->uuid('uuid')->nullable()->after('id')->unique('messages_uuid_unique');
            }
        });

        // One UPDATE per batch, with bound values. Not MySQL's UUID(): that one is time and host based, so guessable.
        DB::table('messages')->whereNull('uuid')->select('id')->chunkById(self::BATCH, function ($rows) {
            $cases = [];
            $bindings = [];
            $ids = [];
            foreach ($rows as $row) {
                $cases[] = 'WHEN ? THEN ?';
                $bindings[] = (int) $row->id;
                $bindings[] = (string) Str::uuid();
                $ids[] = (int) $row->id;
            }

            DB::update(
                'UPDATE messages SET uuid = CASE id ' . implode(' ', $cases) . ' END WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')',
                array_merge($bindings, $ids)
            );
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'uuid')) {
                $table->dropUnique('messages_uuid_unique');
                $table->dropColumn('uuid');
            }
        });
    }
};
