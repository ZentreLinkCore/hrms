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
        CREATE VIEW vw_site AS
            SELECT a.id, a.name, b.regDesc, c.provDesc, d.citymunDesc
            FROM site a 
                LEFT JOIN region b ON a.region_id = b.id
                LEFT JOIN province c ON a.province_id = c.id
                LEFT JOIN municipality d ON a.municipal_id = d.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_site");
    }
};
