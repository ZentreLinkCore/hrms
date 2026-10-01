<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\ChannelSection;
use App\Models\ChannelSectionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteChannelSectionHandler extends Handler
{
    public static function execute($data = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        if (!Schema::hasTable('channel_sections')) {
            return true;
        }

        $id   = $data['id'] ?? null;
        $name = trim($data['name'] ?? '');

        if (($id === null || $id === '') && empty($name)) {
            throw new \Exception('Section ID or name is required');
        }

        return DB::transaction(function () use ($user, $id, $name) {
            $matchedIds = [];

            // Step 1: Numeric DB id — most reliable path (sections returned from DB have numeric string ids)
            if ($id !== null && $id !== '' && is_numeric($id)) {
                $matchedIds = ChannelSection::where('account_id', $user->id)
                    ->where('id', (int) $id)
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
            }

            // Step 2: Fallback — match by section name (handles client-generated cg- IDs passed as id or name)
            if (empty($matchedIds) && !empty($name)) {
                $matchedIds = ChannelSection::where('account_id', $user->id)
                    ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
            }

            // Step 3: Non-numeric id string — strip cg- prefix and try as name
            if (empty($matchedIds) && $id !== null && $id !== '' && !is_numeric($id)) {
                $cleanId = str_ireplace('cg-', '', (string) $id);
                if (!empty($cleanId)) {
                    $matchedIds = ChannelSection::where('account_id', $user->id)
                        ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($cleanId)])
                        ->where('status', 1)
                        ->pluck('id')
                        ->toArray();
                }
            }

            if (empty($matchedIds)) {
                // Nothing to delete (may already be deleted) — success
                return true;
            }

            // Hard delete — a removed section has no further use. Items go first
            // so none is left pointing at a missing section (there are no
            // DB-level FKs to cascade it). The channels themselves are untouched.
            ChannelSectionItem::whereIn('channel_section_id', $matchedIds)->delete();
            ChannelSection::whereIn('id', $matchedIds)->delete();

            return true;
        });
    }
}
