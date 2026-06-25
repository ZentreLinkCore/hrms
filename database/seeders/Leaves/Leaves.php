<?php

namespace Database\Seeders\Leaves;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Leaves extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement("
        INSERT INTO `leaves` (
            `id`, `idclasstrans`, `type`, `hours`, `idtype`, `isconvertible`,
            `accumulation`, `active`, `imgicon`, `color`, `alias`, `created_at`, `updated_at`
        )
        VALUES (1,43,'Sick Leave',112,1,'Y','Yearly','Y','sick.png','#065535','SL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (2,42,'Vacation Leave',112,1,'Y','Yearly','Y','vacation.png','#0a75ad','VL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (3,47,'Leave Without Pay',112,1,'N','Yearly','Y','lwop.png','#525050','LWOP','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (4,48,'Solo Parent Leave',24,1,'N','Yearly','Y','solo.png','#395723','SPL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (5,45,'Paternity Leave',56,1,'N','Yearly','Y','pl.png','#7e6000','PL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (6,157,'Sick Leave Holiday',24,1,'N','Yearly','Y','slh.png',NULL,'SLH','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (7,156,'Union Leave',24,1,'N','Yearly','Y','ul.png',NULL,'UL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (8,139,'Incentive Leave',24,1,'N','Yearly','Y','il.png',NULL,'IL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (9,83,'Emergency Leave',24,1,'N','Yearly','Y','el.png','#0071c0','EL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (10,86,'Magna Carta Leave',30,1,'N','Yearly','Y','mc.png','#1f4e78','MC','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (11,87,'Bereavement Leave',24,1,'N','Yearly','Y','berl.png','#58267f','BL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (12,90,'Maternity Leave',840,1,'N','Yearly','Y','ml.png','#7e6000','ML','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (13,158,'Suspension',24,1,'N','Yearly','Y','sus.png',NULL,'S','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (14,159,'Prolonged Sick leave',24,1,'N','Yearly','Y','psl.png',NULL,'PSL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (15,160,'Victims of Violence Against Women and their Children',24,1,'N','Yearly','Y','vvawc.png',NULL,'VVAWC','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (16,161,'Birthday Leave',8,1,'N','Birthday','Y',NULL,'#FF0000','BDL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (17,162,'Compensatory Leave',112,1,'N','Monthly','Y',NULL,'#F39C12','CL','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (33,42,'Annual Leave',120,1,'N','Yearly','Y',NULL,'#01C7CB','A','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (34,244,'Maternity Leave Without Pay',0,1,'N','Yearly','Y','lwop.png','#525050','MLWOP','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (35,NULL,'Mental Health Leave ',16,1,'N',NULL,'Y',NULL,'#C0C0C0','MH','2024-11-26 00:00:00','2024-11-26 00:00:00'),
            (36,247,'Suspension Leave',0,1,'N','Yearly','Y','vacation.png','#0a75ad','SVL','2024-11-26 00:00:00','2024-11-26 00:00:00');
        ");
    }
}
