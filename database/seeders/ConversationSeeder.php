<?php

namespace Database\Seeders;

use App\Models\Conversation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ConversationSeeder extends Seeder
{
    /**
     * Seeds default company-wide channels:
     * 1. General (default channel for all active employees)
     * 2. Company Announcements (official broadcast channel)
     */
    public function run(): void
    {
        $defaultChannels = [
            [
                'name'        => 'General',
                'type'        => 'channel',
                'description' => 'Default company-wide channel for all employees',
                'role'        => 'all',
                'is_private'  => false,
                'created_by'  => null,
                'is_archived' => false,
                'is_system'   => true,
                'status'      => 1,
            ],
            [
                'name'        => 'Company Announcements',
                'type'        => 'announcement',
                'description' => 'Official company-wide announcements and updates',
                'role'        => 'all',
                'is_private'  => false,
                'created_by'  => null,
                'is_archived' => false,
                'is_system'   => true,
                'status'      => 1,
            ],
        ];

        foreach ($defaultChannels as $channelData) {
            $data = [];
            foreach ($channelData as $col => $val) {
                if (Schema::hasColumn('conversations', $col)) {
                    $data[$col] = $val;
                }
            }

            Conversation::updateOrCreate(
                [
                    'name' => $channelData['name'],
                    'type' => $channelData['type'],
                ],
                $data
            );
        }
    }
}
