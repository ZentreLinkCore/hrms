<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE VIEW vw_account_leaves AS
            SELECT a.id, 
                   a.idacct, 
                   a.idleave, 
                   b.idclasstrans, 
                   b.hours, 
                   b.idtype, 
                   b.isconvertible, 
                   b.accumulation, 
                   b.active, 
                   b.imgicon, 
                   b.color, 
                   b.alias,
                   b.type, 
                   a.entitle, 
                   a.used, 
                   a.balance, 
                   a.pending_bal, 
                   a.carry_over, 
                   a.isclosed, 
                   a.prev_used, 
                   a.conversion, 
                   a.eto_stat,
                   a.created_at, 
                   a.updated_at
            FROM account_leaves AS a LEFT JOIN leaves as b ON a.idleave = b.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_account_leaves");
    }
};
