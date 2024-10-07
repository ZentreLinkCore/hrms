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
            CREATE VIEW vw_users_details AS
            SELECT 
                a.id               AS id,
                a.empid            AS empid,
                concat(a.lname,', ',a.fname,' ',ifnull(concat(upper(substr(a.mname,1,1)),'. '),''),ifnull(a.suffix,'')) AS fullname,
                a.fname            AS fname,
                a.lname            AS lname,
                a.mname            AS mname,
                a.suffix           AS suffix,
                a.nickname         AS nickname,
                a.gender           AS gender,
                a.bdate            AS bdate,
                a.email            AS email,
                a.cnumber          AS contact_number,
                a.addr_street      AS addr_street,
                a.addr_area        AS addr_area,
                a.addr_city        AS addr_city,
                a.addr_prov        AS addr_prov,
                a.addr_code        AS addr_code,
                a.per_street       AS per_street,
                a.per_area         AS per_area,
                a.per_city         AS per_city,
                a.per_prov         AS per_prov,
                a.per_code         AS per_code,
                (case when (a.addr_flag = 1) then concat(a.per_street,', ',a.per_area,', ',a.per_city,', ',a.per_prov,', ',a.per_code) else concat(a.addr_street,', ',a.addr_area,', ',a.addr_city,', ',a.addr_prov,', ',a.addr_code) end) AS address,
                a.birth_place      AS birth_place,
                a.civil_status     AS civil_status,
                a.dependents       AS dependents,
                a.spouse           AS spouse,
                a.citizenship      AS nationality,
                a.religion         AS religion,
                a.bloodtype        AS bloodtype,
                a.height_ft        AS height_ft,
                a.height_inch      AS height_inch,
                a.weight           AS weight,
                a.emergency_name   AS emergency_name,
                a.emergency_number AS emergency_number,
                c.name             AS unit,
                c.id               AS unit_id,
                d.name             AS position,
                d.id               AS pos_id,
                f.type             AS emptype,
                f.id               AS emptype_id,
                g.type             AS labortype,
                g.id               AS laborid,
                h.type             AS joblvltype,
                h.id               AS idlvl,
                b.hdate            AS hire_date,
                b.rdate            AS regular_date,
                b.sdate            AS separation_date,
                a.role_access      AS access_type_id,
                e.type             AS access_type,
                a.status           AS status,
                a.addr_flag        AS addr_flag
            FROM users a 
                LEFT JOIN accountjob b ON a.id = b.userid
                LEFT JOIN units c ON b.unitid = c.id
                LEFT JOIN positions d ON b.posid = d.id
                LEFT JOIN accesstype e ON a.role_access = e.id
                LEFT JOIN employee_status f ON b.empstat = f.id
                LEFT JOIN labortype g ON b.laborid = g.id
                LEFT JOIN joblvl h ON b.joblvlid = h.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_users_details");
    }
};
