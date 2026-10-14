<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\IsCurrentApproverAction;
use App\Handlers\Approval\ProcessApprovalDecisionHandler;
use App\Handlers\Handler;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateTicketStatusHandler extends Handler
{
    /**
     * Approves or declines the HR application a chat card is linked to, and moves the card with it.
     *
     * The card and the HR application change together, and only the application's current approver may change
     * either - the rule the manager portal enforces. The application is matched by its exact document number,
     * never by a number pulled out of the ticket id. It is decided by ProcessApprovalDecisionHandler (one
     * transaction, a row lock, the roster / pay-period lock, one approval tier at a time), and the card follows
     * what became of the application: it only reads Approved or Declined once the application does.
     *
     * @param  array  $params  {conversation_id, message_id, status?, status_color?, reason?}
     * @return array{data: array, message: string}
     * @throws \Exception 401 unauthenticated, 404 conversation / message / application not found, 422 status is
     *                    neither Approved nor Declined, 403 not the application's current approver
     * @throws \Illuminate\Http\Exceptions\HttpResponseException the approval flow's own refusal (its status and message)
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversationId = $params['conversation_id'] ?? null;
        $messageId = $params['message_id'] ?? null;

        if (!Conversation::isVisibleTo($conversationId, $user)) {
            throw new \Exception('Conversation not found', 404);
        }

        // Only a real decision: any other word used to be written to the application as a decline.
        $status = ucfirst(strtolower((string) (array_key_exists('status', $params) ? $params['status'] : 'Approved')));
        if (!in_array($status, ['Approved', 'Declined'], true)) {
            throw new \Exception('Status must be Approved or Declined.', 422);
        }
        $statusColor = array_key_exists('status_color', $params) ? $params['status_color'] : ($status === 'Approved' ? 'success' : 'error');

        $message = Message::where('conversation_id', $conversationId)
            ->where('id', $messageId)
            ->first();

        if (!$message) {
            throw new \Exception('Message not found', 404);
        }

        $docnumber = $message->linked_ticket_id;
        $appRecord = ProcessApprovalDecisionHandler::findByDocnumber($docnumber);

        if (!$appRecord) {
            throw new \Exception('Application not found.', 404);
        }

        if (!IsCurrentApproverAction::execute(['application' => $appRecord, 'account_id' => (int) $user->id])) {
            throw new \Exception('Only the approver of this application can change its status.', 403);
        }

        $cardStatus = DB::transaction(function () use ($appRecord, $user, $status, $statusColor, $params, $message) {
            ProcessApprovalDecisionHandler::execute([
                'model_class'   => get_class($appRecord),
                'alias'         => ProcessApprovalDecisionHandler::aliasFor($appRecord),
                'id'            => $appRecord->getKey(),
                'user_id'       => (int) $user->id,
                'status'        => $status === 'Approved' ? 1 : 2,
                'cancel_reason' => array_key_exists('reason', $params) ? $params['reason'] : 'Declined via mobile conversation',
            ]);

            $resulting = (int) $appRecord->fresh()->status;
            $cardStatus = $resulting === 1 ? 'Approved' : ($resulting === 2 ? 'Declined' : null);

            if ($cardStatus !== null) {
                $color = $cardStatus === $status ? $statusColor : ($cardStatus === 'Approved' ? 'success' : 'error');
                $message->linked_ticket_status = $cardStatus;
                $message->linked_ticket_status_color = $color;
                if ($message->linked_ticket_data && is_array($message->linked_ticket_data)) {
                    $ticketData = $message->linked_ticket_data;
                    $ticketData['status'] = $cardStatus;
                    $ticketData['statusColor'] = $color;
                    $ticketData['status_color'] = $color;
                    $message->linked_ticket_data = $ticketData;
                }
                $message->save();
            }

            return $cardStatus;
        });

        $fullTicket = array_merge(
            is_array($message->linked_ticket_data) ? $message->linked_ticket_data : [],
            [
                'id'          => $message->linked_ticket_id,
                'type'        => $message->linked_ticket_type,
                'title'       => $message->linked_ticket_title,
                'status'      => $message->linked_ticket_status,
                'statusColor' => $message->linked_ticket_status_color,
            ]
        );

        return [
            'data' => [
                'message_id'                 => $message->id,
                'linked_ticket_id'           => $message->linked_ticket_id,
                'linked_ticket_type'         => $message->linked_ticket_type,
                'linked_ticket_title'        => $message->linked_ticket_title,
                'linked_ticket_status'       => $message->linked_ticket_status,
                'linked_ticket_status_color' => $message->linked_ticket_status_color,
                'linkedTicket'               => $fullTicket,
                'linked_ticket'              => $fullTicket,
            ],
            'message' => $cardStatus !== null
                ? "Application request marked as {$cardStatus}"
                : 'Your approval was recorded. The request is waiting for the next approver.',
        ];
    }
}
