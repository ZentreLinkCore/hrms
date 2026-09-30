<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\ChannelSection;
use Illuminate\Support\Facades\Schema;

class GetChannelSectionsQuery extends Query
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            return [];
        }

        if (!Schema::hasTable('channel_sections')) {
            return [];
        }

        $sections = ChannelSection::where('account_id', $user->id)
            ->where('status', 1)
            ->with(['items' => function ($q) {
                $q->where('status', 1)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $sections->map(function ($sec) {
            return [
                'id' => (string) $sec->id,
                'name' => $sec->name,
                'icon' => $sec->icon ?? 'folder',
                'sort_order' => (int) ($sec->sort_order ?? 0),
                'is_private' => (bool) (str_contains(strtolower($sec->name), 'private')),
                'conversation_ids' => $sec->items->pluck('conversation_id')->map(fn($id) => (int) $id)->values()->toArray(),
                'conversationIds' => $sec->items->pluck('conversation_id')->map(fn($id) => (int) $id)->values()->toArray(),
                'created_at' => $sec->created_at ? $sec->created_at->timestamp * 1000 : null,
            ];
        })->toArray();
    }
}
