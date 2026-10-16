<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\ChannelSection;
use App\Models\ChannelSectionItem;
use Illuminate\Support\Facades\DB;

class MoveChannelToSectionHandler extends Handler
{
    public static function execute($data = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $conversationId = (int) ($data['conversation_id'] ?? 0);
        $sectionId = $data['section_id'] ?? null;

        if (!$conversationId) {
            throw new \Exception('Conversation ID is required');
        }

        return DB::transaction(function () use ($user, $conversationId, $sectionId) {
            // Find all user's active sections
            $userSectionIds = ChannelSection::where('account_id', $user->id)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();

            // 1. Remove this channel from all user's sections first
            if (!empty($userSectionIds)) {
                ChannelSectionItem::whereIn('channel_section_id', $userSectionIds)
                    ->where('conversation_id', $conversationId)
                    ->update(['status' => 0]);
            }

            // 2. If target section is provided and not 'default', add channel to target section
            if ($sectionId && $sectionId !== 'default') {
                $isPrivate = \App\Models\Conversation::where('id', $conversationId)
                    ->where('is_private', 1)
                    ->exists();
                if ($isPrivate) {
                    throw new \Exception('Private channels cannot be moved to custom sections', 422);
                }

                $targetSection = null;
                if (is_numeric($sectionId)) {
                    $targetSection = ChannelSection::where('id', $sectionId)
                        ->where('account_id', $user->id)
                        ->where('status', 1)
                        ->first();
                }

                if (!$targetSection && is_string($sectionId)) {
                    $targetSection = ChannelSection::where('account_id', $user->id)
                        ->where('name', $sectionId)
                        ->where('status', 1)
                        ->first();
                }

                if ($targetSection) {
                    $maxSort = (int) ChannelSectionItem::where('channel_section_id', $targetSection->id)
                        ->where('status', 1)
                        ->max('sort_order');

                    ChannelSectionItem::updateOrCreate(
                        [
                            'channel_section_id' => $targetSection->id,
                            'conversation_id' => $conversationId,
                        ],
                        [
                            'sort_order' => $maxSort + 1,
                            'status' => 1,
                        ]
                    );
                }
            }

            return true;
        });
    }
}
