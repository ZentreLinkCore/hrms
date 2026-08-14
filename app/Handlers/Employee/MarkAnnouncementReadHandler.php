<?php

namespace App\Handlers\Employee;

use App\Handlers\Handler;
use App\Models\AnnouncementRead;
use Illuminate\Support\Facades\DB;

class MarkAnnouncementReadHandler extends Handler
{
    /**
     * Mark a single announcement as read for the authenticated employee.
     * Idempotent: uses updateOrInsert so re-submitting is safe.
     *
     * @param  array $params  ['announcement_id' => int, 'idacct' => int]
     * @return bool
     */
    public static function execute($params = [])
    {
        $announcementId = (int) ($params['announcement_id'] ?? 0);
        $idacct         = (int) ($params['idacct'] ?? 0);

        if (!$announcementId || !$idacct) {
            return false;
        }

        DB::transaction(function () use ($announcementId, $idacct) {
            AnnouncementRead::updateOrCreate(
                ['announcement_id' => $announcementId, 'idacct' => $idacct],
                ['read_at' => now()]
            );
        });

        return true;
    }
}
