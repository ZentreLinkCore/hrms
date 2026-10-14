<?php

namespace Tests\Feature\Messages;

use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

/**
 * After the migrations run, the messaging tables, columns and indexes the code reads and writes exist.
 * One test per migration group of the messaging work; the unique member index and the thread
 * back-fill have their own tests (ConversationMembersUniqueIndexTest, ThreadBroadcastBackfillMigrationTest).
 */
class MessagingSchemaTest extends MessagesFeatureTestCase
{
    /** @return array<string, array> the column definitions of a table by name */
    private function columns(string $table): array
    {
        $this->assertTrue(Schema::hasTable($table), "table {$table} exists");

        return collect(Schema::getColumns($table))->keyBy('name')->all();
    }

    private function assertIndex(string $table, array $columns, ?string $name = null, ?bool $unique = null): void
    {
        $found = collect(Schema::getIndexes($table))->first(
            fn (array $index) => $index['columns'] === $columns && ($name === null || $index['name'] === $name)
        );

        $this->assertNotNull($found, "{$table} has an index on (" . implode(', ', $columns) . ')' . ($name ? " named {$name}" : ''));
        if ($unique !== null) {
            $this->assertSame($unique, (bool) $found['unique'], "{$table}({" . implode(', ', $columns) . '}) uniqueness');
        }
    }

    #[Test]
    public function the_channel_section_tables_exist_with_indexed_relationship_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('channel_sections', [
            'id', 'account_id', 'name', 'icon', 'sort_order', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertIndex('channel_sections', ['account_id']);

        $this->assertTrue(Schema::hasColumns('channel_section_items', [
            'id', 'channel_section_id', 'conversation_id', 'sort_order', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertIndex('channel_section_items', ['channel_section_id']);
        $this->assertIndex('channel_section_items', ['conversation_id']);
    }

    #[Test]
    public function the_custom_mention_table_exists_and_messages_keep_their_mentions(): void
    {
        $this->assertTrue(Schema::hasColumns('custom_mentions', [
            'id', 'conversation_id', 'name', 'display_name', 'description', 'user_ids', 'created_by', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertIndex('custom_mentions', ['conversation_id']);
        $this->assertIndex('custom_mentions', ['name']);
        $this->assertIndex('custom_mentions', ['created_by']);

        $mentions = $this->columns('messages')['mentions'];
        $this->assertTrue($mentions['nullable']);
        $this->assertSame('json', $mentions['type_name']);
    }

    #[Test]
    public function the_channel_join_request_table_has_a_unique_request_per_status(): void
    {
        $this->assertTrue(Schema::hasColumns('channel_join_requests', [
            'id', 'conversation_id', 'account_id', 'status', 'reviewed_by', 'reviewed_at', 'created_at', 'updated_at',
        ]));
        $this->assertIndex('channel_join_requests', ['conversation_id', 'account_id', 'status'], 'conv_account_status_unique', true);
        $this->assertIndex('channel_join_requests', ['conversation_id']);
        $this->assertIndex('channel_join_requests', ['account_id']);
        $this->assertIndex('channel_join_requests', ['status']);

        $this->assertSame('pending', trim((string) $this->columns('channel_join_requests')['status']['default'], "'"));
    }

    #[Test]
    public function messages_carry_the_edit_delete_ticket_system_event_pin_and_thread_columns(): void
    {
        $columns = $this->columns('messages');

        foreach ([
            'is_edited', 'is_deleted', 'linked_ticket_data', 'mentions', 'system_event',
            'is_pinned', 'pinned_at', 'pinned_by', 'reply_to_id', 'is_thread_broadcast',
        ] as $name) {
            $this->assertArrayHasKey($name, $columns, "messages.{$name}");
        }

        foreach (['is_edited', 'is_deleted', 'is_pinned', 'is_thread_broadcast'] as $flag) {
            $this->assertFalse($columns[$flag]['nullable'], "messages.{$flag} is not nullable");
            $this->assertSame('0', (string) $columns[$flag]['default'], "messages.{$flag} defaults to false");
        }
        foreach (['linked_ticket_data', 'system_event', 'pinned_at', 'pinned_by'] as $nullable) {
            $this->assertTrue($columns[$nullable]['nullable'], "messages.{$nullable} is nullable");
        }
        $this->assertSame('json', $columns['system_event']['type_name']);

        $this->assertIndex('messages', ['is_pinned']);
        $this->assertIndex('messages', ['pinned_by']);
        $this->assertIndex('messages', ['conversation_id', 'is_pinned'], 'idx_messages_conversation_is_pinned');
        $this->assertIndex('messages', ['conversation_id', 'reply_to_id', 'is_thread_broadcast'], 'messages_thread_listing_index');
    }

    #[Test]
    public function conversations_carry_the_privacy_avatar_status_system_and_approval_columns(): void
    {
        $columns = $this->columns('conversations');

        foreach (['created_by', 'is_private', 'avatar', 'status', 'is_archived', 'is_system', 'requires_approval'] as $name) {
            $this->assertArrayHasKey($name, $columns, "conversations.{$name}");
        }

        foreach (['is_private', 'is_archived', 'is_system', 'requires_approval'] as $flag) {
            $this->assertFalse($columns[$flag]['nullable'], "conversations.{$flag} is not nullable");
            $this->assertSame('0', (string) $columns[$flag]['default'], "conversations.{$flag} defaults to false");
        }
        $this->assertTrue($columns['created_by']['nullable']);
        $this->assertIndex('conversations', ['is_system']);
    }

    #[Test]
    public function members_have_an_admin_flag_and_a_unique_row_per_account_and_conversation(): void
    {
        $columns = $this->columns('conversation_members');

        $this->assertArrayHasKey('is_admin', $columns);
        $this->assertSame('0', (string) $columns['is_admin']['default']);
        $this->assertArrayHasKey('last_read_message_id', $columns);
        $this->assertIndex('conversation_members', ['conversation_id', 'account_id'], 'uq_conversation_members_conv_account', true);
    }

    #[Test]
    public function attachments_keep_nullable_display_dimensions_and_reactions_compare_emoji_exactly(): void
    {
        $attachments = $this->columns('message_attachments');
        foreach (['width', 'height'] as $dimension) {
            $this->assertArrayHasKey($dimension, $attachments);
            $this->assertTrue($attachments[$dimension]['nullable'], "message_attachments.{$dimension} is nullable");
            $this->assertStringContainsString('int', $attachments[$dimension]['type_name']);
        }

        // Binary collation: two different emoji never compare equal.
        $this->assertSame('utf8mb4_bin', $this->columns('message_reactions')['emoji']['collation']);
    }
}
