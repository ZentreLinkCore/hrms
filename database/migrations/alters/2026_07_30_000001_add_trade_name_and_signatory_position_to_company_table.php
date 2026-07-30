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
        Schema::table('company', function (Blueprint $table) {
            if (! Schema::hasColumn('company', 'trade_name')) {
                $table->string('trade_name')->nullable()->after('companyname');
            }
            if (! Schema::hasColumn('company', 'signatory_position')) {
                $table->string('signatory_position')->nullable()->after('employername');
            }
            if (! Schema::hasColumn('company', 'signatory_pos_id')) {
                // Relationship column -> positions.id. Indexed, not a DB-level FK:
                // referential integrity is enforced in the Query/Handler layer.
                $table->unsignedBigInteger('signatory_pos_id')->nullable()->after('signatory_position')->index();
            }
            if (! Schema::hasColumn('company', 'status')) {
                $table->tinyInteger('status')->unsigned()->default(1)->after('vision');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company', function (Blueprint $table) {
            foreach (['trade_name', 'signatory_position', 'signatory_pos_id', 'status'] as $column) {
                if (Schema::hasColumn('company', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
