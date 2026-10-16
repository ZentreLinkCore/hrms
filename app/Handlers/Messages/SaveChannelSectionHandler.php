<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\ChannelSection;
use App\Models\ChannelSectionItem;
use Illuminate\Support\Facades\DB;

class SaveChannelSectionHandler extends Handler
{
    public static function execute($data = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $id = $data['id'] ?? null;
        $name = trim($data['name'] ?? '');
        $originalName = trim($data['original_name'] ?? '');
        $icon = $data['icon'] ?? 'folder';
        $rawConvIds = $data['conversation_ids'] ?? $data['conversationIds'] ?? [];
        $conversationIds = is_array($rawConvIds)
            ? array_map('intval', $rawConvIds)
            : [];

        // Private channels cannot be added to custom sections
        if (!empty($conversationIds)) {
            $privateIds = \App\Models\Conversation::whereIn('id', $conversationIds)
                ->where('is_private', 1)
                ->pluck('id')
                ->map(fn($v) => (int) $v)
                ->toArray();
            if (!empty($privateIds)) {
                $conversationIds = array_values(array_diff($conversationIds, $privateIds));
            }
        }

        if (empty($name)) {
            throw new \Exception('Section name cannot be empty');
        }

        return DB::transaction(function () use ($user, $id, $name, $originalName, $icon, $conversationIds) {
            $section = null;
            if ($id && is_numeric($id)) {
                $section = ChannelSection::where('id', $id)
                    ->where('account_id', $user->id)
                    ->where('status', 1)
                    ->first();
            }

            // If not found by ID, check by original name (if renamed)
            if (!$section && !empty($originalName)) {
                $section = ChannelSection::where('account_id', $user->id)
                    ->where('name', $originalName)
                    ->where('status', 1)
                    ->first();
            }

            // A section the caller has not saved before must not take over one that already uses the name: the
            // update below would soft-delete every channel of that section that is missing from this list.
            if (!$section) {
                $nameInUse = ChannelSection::where('account_id', $user->id)
                    ->where('name', $name)
                    ->where('status', 1)
                    ->exists();
                if ($nameInUse) {
                    throw new \Exception("You already have a section named \"{$name}\".", 409);
                }
            }

            if (!$section) {
                $maxSort = (int) ChannelSection::where('account_id', $user->id)->max('sort_order');
                $section = ChannelSection::create([
                    'account_id' => $user->id,
                    'name' => $name,
                    'icon' => $icon,
                    'sort_order' => $maxSort + 1,
                    'status' => 1,
                ]);
            } else {
                $section->name = $name;
                $section->icon = $icon;
                $section->status = 1;
                $section->save();
            }

            // Remove assigned channels from user's other sections (single-section rule)
            if (!empty($conversationIds)) {
                $userSectionIds = ChannelSection::where('account_id', $user->id)->pluck('id')->toArray();
                if (!empty($userSectionIds)) {
                    ChannelSectionItem::whereIn('channel_section_id', $userSectionIds)
                        ->where('channel_section_id', '!=', $section->id)
                        ->whereIn('conversation_id', $conversationIds)
                        ->update(['status' => 0]);
                }
            }

            // Soft-delete removed items from this section
            ChannelSectionItem::where('channel_section_id', $section->id)
                ->whereNotIn('conversation_id', $conversationIds)
                ->update(['status' => 0]);

            // Upsert active items
            foreach ($conversationIds as $sortOrder => $convId) {
                ChannelSectionItem::updateOrCreate(
                    [
                        'channel_section_id' => $section->id,
                        'conversation_id' => $convId,
                    ],
                    [
                        'sort_order' => $sortOrder,
                        'status' => 1,
                    ]
                );
            }

            return [
                'id' => (string) $section->id,
                'name' => $section->name,
                'icon' => $section->icon ?? 'folder',
                'sort_order' => (int) $section->sort_order,
                'is_private' => (bool) (str_contains(strtolower($section->name), 'private')),
                'conversation_ids' => $conversationIds,
                'created_at' => $section->created_at ? $section->created_at->timestamp * 1000 : null,
            ];
        });
    }
}
