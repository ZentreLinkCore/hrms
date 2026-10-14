<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Tests\Feature\DisposableDatabaseTestCase;

/**
 * Shared fixtures for the messaging feature tests (disposable database only, see the parent).
 */
abstract class MessagesFeatureTestCase extends DisposableDatabaseTestCase
{
    protected function makeConversation(array $attributes = [], array $memberIds = []): Conversation
    {
        $n = $this->nextSequence();

        $conversation = Conversation::create($attributes + [
            'name' => "conversation-{$n}",
            'type' => 'channel',
        ]);

        foreach ($memberIds as $accountId) {
            DB::table('conversation_members')->insert([
                'conversation_id' => $conversation->id,
                'account_id'      => $accountId,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        return $conversation;
    }

    protected function makeMessage(Conversation $conversation, Account $sender, string $text = 'hello'): Message
    {
        return Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $sender->id,
            'text'            => $text,
        ]);
    }

    protected function lastReadOf(Conversation $conversation, Account $account): ?int
    {
        $value = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $account->id)
            ->value('last_read_message_id');

        return $value === null ? null : (int) $value;
    }

    protected function memberRowCount(Conversation $conversation, Account $account): int
    {
        return DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $account->id)
            ->count();
    }
}
