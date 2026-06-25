<?php

namespace App\Domain\Handlers\Messages;

use App\Domain\Handlers\Handler;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SendMessageHandler extends Handler
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversationId = $params['conversation_id'] ?? null;
        $text = $params['text'] ?? '';
        $replyTo = $params['reply_to'] ?? null;
        $attachments = $params['attachments'] ?? [];

        if (!$conversationId) {
            throw new \Exception('Conversation ID is required', 400);
        }

        return DB::transaction(function () use ($user, $conversationId, $text, $replyTo, $attachments) {
            // Resolve reply_to_id (could be passed directly, or nested inside replyTo object)
            $replyToId = null;
            if ($replyTo) {
                if (is_numeric($replyTo)) {
                    $replyToId = (int)$replyTo;
                } elseif (is_array($replyTo) && isset($replyTo['id'])) {
                    $replyToId = (int)$replyTo['id'];
                } elseif (is_object($replyTo) && isset($replyTo->id)) {
                    $replyToId = (int)$replyTo->id;
                }
            }

            // Check if text contains Ticket references to auto-link
            $linkedTicket = self::parseTicketLinks($text);

            $message = Message::create([
                'conversation_id' => $conversationId,
                'sender_id' => $user->id,
                'text' => $text,
                'reply_to_id' => $replyToId,
                'linked_ticket_id' => $linkedTicket['id'] ?? null,
                'linked_ticket_type' => $linkedTicket['type'] ?? null,
                'linked_ticket_title' => $linkedTicket['title'] ?? null,
                'linked_ticket_status' => $linkedTicket['status'] ?? null,
                'linked_ticket_status_color' => $linkedTicket['status_color'] ?? null,
            ]);

            // Save attachments
            foreach ($attachments as $att) {
                MessageAttachment::create([
                    'message_id' => $message->id,
                    'name' => $att['name'] ?? 'attachment.dat',
                    'size' => $att['size'] ?? '0 KB',
                    'type' => $att['type'] ?? 'file',
                    'path' => $att['path'] ?? 'uploads/attachments/' . Str::random(20),
                ]);
            }

            // Load relations to return full formatted object
            $message->load(['sender', 'reactions', 'attachments', 'parent.sender']);

            $timeStr = $message->created_at->format('h:i A');

            return [
                'id' => $message->id,
                'text' => $message->text,
                'isSent' => true,
                'sender' => 'You',
                'time' => $timeStr,
                'read' => false,
                'replyTo' => $message->parent ? [
                    'id' => $message->parent->id,
                    'text' => $message->parent->text,
                    'sender' => $message->parent->sender_id === $user->id ? 'You' : ($message->parent->sender ? ($message->parent->sender->fname . ' ' . $message->parent->sender->lname) : 'Colleague')
                ] : null,
                'reactions' => [],
                'attachments' => $message->attachments->map(function ($att) {
                    return [
                        'id' => $att->id,
                        'name' => $att->name,
                        'size' => $att->size,
                        'type' => $att->type,
                        'path' => $att->path
                    ];
                })->all(),
                'linkedTicket' => $message->linked_ticket_id ? [
                    'id' => $message->linked_ticket_id,
                    'type' => $message->linked_ticket_type,
                    'title' => $message->linked_ticket_title,
                    'status' => $message->linked_ticket_status,
                    'statusColor' => $message->linked_ticket_status_color
                ] : null
            ];
        });
    }

    private static function parseTicketLinks($text)
    {
        // Matches patterns like #LV-2026-001, #ATT-2026-104, #PAY-2026-088
        if (preg_match('/#(LV|ATT|PAY)-2026-\d+/', $text, $matches)) {
            $ticketId = ltrim($matches[0], '#');
            $prefix = $matches[1];

            if ($prefix === 'LV') {
                return [
                    'id' => $ticketId,
                    'type' => 'leave',
                    'title' => 'Sick Leave Request (' . $ticketId . ')',
                    'status' => 'Pending Approval',
                    'status_color' => 'amber'
                ];
            } elseif ($prefix === 'ATT') {
                return [
                    'id' => $ticketId,
                    'type' => 'attendance',
                    'title' => 'Shift Log Adjustment Dispute (' . $ticketId . ')',
                    'status' => 'In Progress',
                    'status_color' => 'blue'
                ];
            } elseif ($prefix === 'PAY') {
                return [
                    'id' => $ticketId,
                    'type' => 'payroll',
                    'title' => 'OT Adjustments (' . $ticketId . ')',
                    'status' => 'Resolved',
                    'status_color' => 'green'
                ];
            }
        }

        return [];
    }
}
