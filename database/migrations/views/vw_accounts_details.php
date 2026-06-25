<?php

use Illuminate\Database\Migrations\Migration;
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
            CREATE OR REPLACE VIEW vw_accounts_details AS
            SELECT 
                a.id                                        AS id,
                a.empid                                     AS empid,
                concat(a.lname,', ',a.fname,' ',ifnull(concat(upper(substr(a.mname,1,1)),'. '),''),ifnull(a.suffix,'')) AS fullname,
                a.fname                                     AS fname,
                a.lname                                     AS lname,
                a.mname                                     AS mname,
                a.suffix                                    AS suffix,
                a.nickname                                  AS nickname,
                a.salutation                                AS salutation,
                a.pic                                       AS profile,
                a.gender                                    AS gender,
                a.bdate                                     AS bdate,
                a.email                                     AS email,
                a.cnumber                                   AS contact_number,
                a.addr_street                               AS addr_street,
                a.addr_area                                 AS addr_area,
                a.addr_city                                 AS addr_city,
                a.addr_prov                                 AS addr_prov,
                a.addr_code                                 AS addr_code,
                a.per_street                                AS per_street,
                a.per_area                                  AS per_area,
                a.per_city                                  AS per_city,
                a.per_prov                                  AS per_prov,
                a.per_code                                  AS per_code,
                (case when (a.addr_flag = 1) then concat(a.per_street,', ',a.per_area,', ',a.per_city,', ',a.per_prov,', ',a.per_code) else concat(a.addr_street,', ',a.addr_area,', ',a.addr_city,', ',a.addr_prov,', ',a.addr_code) end) AS address,
                a.birth_place                               AS birth_place,
                a.civil_status                              AS civil_status,
                a.dependents                                AS dependents,
                a.spouse                                    AS spouse,
                a.nationality                               AS nationality,
                a.religion                                  AS religion,
                a.bloodtype                                 AS bloodtype,
                a.height                                    AS height,
                a.weight                                    AS weight,
                a.emergency_name                            AS emergency_name,
                a.emergency_number                          AS emergency_number,
                a.relationship                              AS relationship,
                b.unitid                                    AS unit_id,
                f.name                                      AS unit,
                b.posid                                     AS pos_id,
                p.name                                      AS position,
                b.empstat                                   AS emptype_id,
                b.laborid                                   AS laborid,
                b.joblvlid                                  AS idlvl,
                b.paygrpid		                            AS idpaygrp,
                b.wshift                                    AS wshift_id,
                e.type                                      AS wshift,
                b.wshifttype                                AS wshifttype_id,
                b.hdate                                     AS hire_date,
                b.rdate                                     AS regular_date,
                b.sdate                                     AS separation_date,
                (CASE 
                    WHEN DATE_FORMAT(`b`.`hdate`, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d')
                    THEN DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(`b`.`hdate`, '%m-%d')))
                    ELSE DATE(CONCAT(YEAR(CURDATE()) + 1, '-', DATE_FORMAT(`b`.`hdate`, '%m-%d')))
                END) AS `anniv_date`,
                TIMESTAMPDIFF(YEAR, `b`.`hdate`, CURDATE()) AS `years_of_service`,
                a.role_access                               AS access_type_id,
                c.type                                      AS access_type,
                b.site                                      AS site,
                a.status                                    AS status,
                a.addr_flag                                 AS addr_flag,
                b.salary		                            AS salary,
                IFNULL(d.effective_date, b.hdate)           AS salary_effective_date,
                b.daysmonth                                 AS daysmonth,
                a.tin                                       AS tin_no,
                a.tin_date                                  AS tin_date,
                a.sss                                       AS sss_no,
                a.sss_date                                  AS sss_date,
                a.philhealth                                AS philhealth_no,
                a.philhealth_date                           AS philhealth_date,
                a.pag_ibig                                  AS hdmf_no,
                a.pag_ibig_date                             AS pag_ibig_date,
                a.bank_account                              AS bank_acc_no,
                a.bankid                                    AS bankid,
                a.passport                                  AS passport,
                a.driver_licence                            AS driver_licence,
                a.prc_licence                               AS prc_licence,
                b.payrelease                                AS payrelease,
                b.basicpay                                  AS idbasicpay,
                b.absences                                  AS idabsences,
                b.lates                                     AS idlates,
                b.undertime                                 AS idundertime,
                b.cba                                       AS cba,
                b.sc_stat                                   AS sc_stat,
                b.sss_type                                  AS sss_type_id,
                b.sss_period_type                           AS sss_period_type,
                b.sss_amount                                AS sss_amount,
                b.ibig_type                                 AS ibig_type_id,
                b.ibig_period_type                          AS ibig_period_type,
                b.ibig_amount                               AS ibig_amount,
                b.philhealth_type                           AS philhealth_type_id,
                b.philhealth_period_type                    AS philhealth_period_type,
                b.philhealth_amount                         AS philhealth_amount,
                b.internal_revenue                          AS internal_revenue,
                b.internal_revenue_period_type              AS internal_revenue_period_type,
                b.prev_employer                             AS prev_employer,
                a.isprivacy                                 AS isprivacy,
                a.is_hold                                   AS is_hold,
                a.is_suspended                              AS is_suspended,
                a.privacy_filename                          AS privacy_filename
            FROM accounts a 
                LEFT JOIN accountjob b ON a.id = b.idacct
                LEFT JOIN positions p ON b.posid = p.id
                LEFT JOIN accesstype c ON a.role_access = c.id
                LEFT JOIN salary_history d ON a.id = d.idacct AND d.status = 1
                LEFT JOIN shift e ON b.wshift = e.id
                LEFT JOIN units f ON b.unitid = f.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vw_accounts_details');
    }
};
