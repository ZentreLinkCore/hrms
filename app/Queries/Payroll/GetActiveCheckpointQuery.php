<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\ProcessingCheckpoint;

class GetActiveCheckpointQuery extends Query
{
    /**
     * Fetch active interrupted checkpoint for a given user and task scope key.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $idacct   = $params['idacct'] ?? null;
        $taskType = $params['task_type'] ?? null;
        $scopeKey = $params['scope_key'] ?? null;

        if (empty($scopeKey)) {
            return ['checkpoint' => null];
        }

        $query = ProcessingCheckpoint::query()
            ->where('scope_key', $scopeKey)
            ->whereIn('status', ['in_progress', 'interrupted'])
            ->where('updated_at', '>=', now()->subHours(24));

        if (!empty($idacct)) {
            $query->where('idacct', $idacct);
        }

        if (!empty($taskType)) {
            $query->where('task_type', $taskType);
        }

        $checkpoint = $query->orderBy('id', 'desc')->first();

        return [
            'checkpoint' => $checkpoint
        ];
    }
}
