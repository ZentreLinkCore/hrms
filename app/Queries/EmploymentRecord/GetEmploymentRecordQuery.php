<?php

namespace App\Queries\EmploymentRecord;

use App\Queries\Query;
use App\Models\SchoolBackground;
use App\Models\WorkExperience;
use App\Models\ExamsTakenModel;
use App\Models\LicensesModel;
use App\Models\TrainingModel;
use App\Models\DisciplinaryActionModel;
use App\Models\Awards;
use Illuminate\Support\Facades\DB;

/**
 * GetEmploymentRecordQuery
 *
 * Centralized, high-performance query service for all Employment Record reports.
 * Completely eliminates N+1 queries by bulk eager-fetching child relations in a single
 * WHERE IN query per page, and attaches details in-memory.
 */
class GetEmploymentRecordQuery extends Query
{
    /**
     * Educational Attainment Report
     */
    public static function getEducationalAttainment(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('educational', 'vw_accounts_details.id', '=', 'educational.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('educational.id')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('educational.from', 'like', "%{$search}%")
                    ->orWhere('educational.to', 'like', "%{$search}%")
                    ->orWhere('educational.lvl', 'like', "%{$search}%")
                    ->orWhere('educational.school', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load all educational records for current page in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $educationGrouped = DB::table('educational')
                ->whereIn('idacct', $accountIds)
                ->select('idacct', 'from', 'to', 'lvl', 'school')
                ->orderBy('from', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->education = $educationGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Employment History / Work Experience Report
     */
    public static function getEmploymentHistory(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('work_experience', 'vw_accounts_details.id', '=', 'work_experience.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('work_experience.id')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('work_experience.company', 'like', "%{$search}%")
                    ->orWhere('work_experience.address', 'like', "%{$search}%")
                    ->orWhere('work_experience.position', 'like', "%{$search}%")
                    ->orWhere('work_experience.from', 'like', "%{$search}%")
                    ->orWhere('work_experience.to', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load all work experiences for current page in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $workGrouped = DB::table('work_experience')
                ->whereIn('idacct', $accountIds)
                ->select('idacct', 'company', 'address', 'position', 'from', 'to')
                ->orderBy('from', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->workexperience = $workGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Examinations Taken Report
     */
    public static function getExaminationsTaken(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('trainings_or_exam', 'vw_accounts_details.id', '=', 'trainings_or_exam.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('trainings_or_exam.id')
            ->where('trainings_or_exam.type', '=', 'exam')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.date', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.issueorg', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.description', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.location', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.facilitator', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load exams in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $examsGrouped = DB::table('trainings_or_exam')
                ->whereIn('idacct', $accountIds)
                ->where('type', 'exam')
                ->select('idacct', 'date', 'issueorg', 'description', 'location', 'facilitator')
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->exams = $examsGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Professional Licenses Report
     */
    public static function getLicenses(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('licenses', 'vw_accounts_details.id', '=', 'licenses.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('licenses.id')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('licenses.type', 'like', "%{$search}%")
                    ->orWhere('licenses.number', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load licenses in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $licensesGrouped = DB::table('licenses')
                ->whereIn('idacct', $accountIds)
                ->select('idacct', 'type', 'number')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->lisensya = $licensesGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Trainings Taken Report
     */
    public static function getTrainingsTaken(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('trainings_or_exam', 'vw_accounts_details.id', '=', 'trainings_or_exam.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('trainings_or_exam.id')
            ->where('trainings_or_exam.type', '=', 'training')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.date', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.description', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.facilitator', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.issueorg', 'like', "%{$search}%")
                    ->orWhere('trainings_or_exam.location', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load trainings in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $trainingsGrouped = DB::table('trainings_or_exam')
                ->whereIn('idacct', $accountIds)
                ->where('type', 'training')
                ->select('idacct', 'date', 'issueorg', 'description', 'location', 'facilitator')
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->trainingstaken = $trainingsGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Disciplinary Action Report
     */
    public static function getDisciplinaryActions(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('accountdiscipaction', 'vw_accounts_details.id', '=', 'accountdiscipaction.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('accountdiscipaction.id')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('accountdiscipaction.discip_action', 'like', "%{$search}%")
                    ->orWhere('accountdiscipaction.penalty', 'like', "%{$search}%")
                    ->orWhere('accountdiscipaction.sdate', 'like', "%{$search}%")
                    ->orWhere('accountdiscipaction.edate', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load disciplinary actions in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $discipGrouped = DB::table('accountdiscipaction')
                ->whereIn('idacct', $accountIds)
                ->select('idacct', 'discip_action', 'penalty', 'sdate', 'edate')
                ->orderBy('sdate', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->discipaction = $discipGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Employee Awards Report
     */
    public static function getAwards(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('accountawards', 'vw_accounts_details.id', '=', 'accountawards.idacct')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->whereNotNull('accountawards.id')
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('accountawards.title', 'like', "%{$search}%")
                    ->orWhere('accountawards.date', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($entries);

        // Bulk load awards in 1 single query (No N+1)
        $accountIds = collect($paginator->items())->pluck('id')->filter()->unique()->values()->all();
        if (!empty($accountIds)) {
            $awardsGrouped = DB::table('accountawards')
                ->whereIn('idacct', $accountIds)
                ->select('idacct', 'title', 'date')
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('idacct');

            foreach ($paginator->items() as $emp) {
                $emp->emp_awards = $awardsGrouped->get($emp->id, collect())->values()->all();
            }
        }

        return $paginator;
    }

    /**
     * Employee Movement Report
     */
    public static function getEmployeeMovements(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('joblvl', 'vw_accounts_details.idlvl', '=', 'joblvl.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile',
                'joblvl.type as joblvl',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.hire_date',
                'vw_accounts_details.regular_date',
                'vw_accounts_details.years_of_service'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->orderBy('vw_accounts_details.fullname', $sort);

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        } else {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('units.name', 'like', "%{$search}%")
                    ->orWhere('positions.name', 'like', "%{$search}%")
                    ->orWhere('joblvl.type', 'like', "%{$search}%");
            });
        }

        return $query->paginate($entries);
    }
}
