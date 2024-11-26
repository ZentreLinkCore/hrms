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
            CREATE VIEW vw_leaves_records AS
            WITH leavecounts AS (
                SELECT idleave, idacct,
                    SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used,
                    SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending
                FROM leave_applications
                GROUP BY idleave, idacct
            )
            SELECT a.`id`, 
                   a.`idacct`, 
                   a.`idleave`, 
                   c.`type`,
                   a.`entitle`,
                   IFNULL(lc.used, 0) AS used,
                   IFNULL(lc.pending, 0) AS pending,
                   a.`entitle` - (IFNULL(lc.used, 0) + IFNULL(lc.pending, 0)) AS balance,
                   a.`eto_stat`
            FROM account_leaves AS a
            LEFT JOIN leavecounts AS lc ON a.`idleave` = lc.`idleave` AND a.`idacct` = lc.`idacct`
            LEFT JOIN `leaves` AS c ON a.`idleave` = c.`id`
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_leaves_records");
    }
};
