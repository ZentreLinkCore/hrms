<?php

namespace App\Actions\Messages;

use App\Actions\Action;

/**
 * Splits a message-search request into its target, filters and free text.
 *
 * Reads the explicit request params (channel, user, from, has_file, days, ...) and the
 * Slack-style modifiers typed inside the query string (`in:#General`, `with:@Maria`,
 * `from:@Maria`, `has:file`, `is:pinned`, `during:7d`, a leading `#channel` / `@colleague`).
 * An explicit param always wins over the same modifier typed in the query. Pure: no
 * database, no auth - SearchMessagesQuery resolves the names it returns.
 */
class ParseSearchSyntaxAction extends Action
{
    /**
     * @param array $params The search request: 'q' / 'query' plus any of 'channel', 'channel_name',
     *                      'user', 'colleague', 'from', 'sender_id', 'has_file', 'has_files',
     *                      'attachment', 'is_pinned', 'pinned', 'days'.
     * @return array{
     *   query: string,
     *   channel: string,
     *   is_direct: bool,
     *   from: string,
     *   from_sender_id: int|null,
     *   has_file: bool,
     *   is_pinned: bool,
     *   days: int|null
     * } `channel` is the channel or colleague name without its `#` / `@`; `is_direct` is true when
     *   it names a colleague; `from_sender_id` is only set from an explicit numeric `sender_id`.
     */
    public static function execute($params = [])
    {
        // `?q[]=x` arrives as an array: only a string is search text, anything else is an empty search.
        $rawQuery = $params['q'] ?? $params['query'] ?? '';
        $queryStr = is_string($rawQuery) ? trim($rawQuery) : '';

        $channelParam = self::scalarText($params['channel'] ?? $params['channel_name'] ?? $params['user'] ?? $params['colleague'] ?? '');
        $isDirectSyntax = false;
        if ($channelParam !== '') {
            if (str_starts_with($channelParam, '@') || isset($params['user']) || isset($params['colleague'])) {
                $isDirectSyntax = true;
            }
            $channelParam = ltrim($channelParam, '#@');
        }

        $hasFile = !empty($params['has_file']) || !empty($params['has_files']) || !empty($params['attachment']);
        $isPinned = !empty($params['is_pinned']) || !empty($params['pinned']);
        $filterDays = isset($params['days']) && is_numeric($params['days']) ? (int)$params['days'] : null;
        $fromSenderId = isset($params['sender_id']) && is_numeric($params['sender_id']) ? (int)$params['sender_id'] : null;
        $fromParam = self::scalarText($params['from'] ?? '');

        // Slack search modifier extractions:
        // 1. has:file or has:attachment
        if (preg_match('/\bhas:(file|attachment|files|attachments)\b/iu', $queryStr)) {
            $hasFile = true;
            $queryStr = trim(preg_replace('/\bhas:(file|attachment|files|attachments)\b/iu', '', $queryStr));
        }

        // 2. is:pinned or has:pin
        if (preg_match('/\b(is:pinned|has:pin)\b/iu', $queryStr)) {
            $isPinned = true;
            $queryStr = trim(preg_replace('/\b(is:pinned|has:pin)\b/iu', '', $queryStr));
        }

        // 3. during:(\d+)d
        if (preg_match('/\bduring:(\d+)d\b/iu', $queryStr, $dMatches)) {
            $filterDays = (int)$dMatches[1];
            $queryStr = trim(preg_replace('/\bduring:(\d+)d\b/iu', '', $queryStr));
        }

        // 4. from:(@?[^\s]+)
        if ($fromParam === '' && !$fromSenderId && preg_match('/\bfrom:(@?[^\s]+)/iu', $queryStr, $fMatches)) {
            $fromParam = ltrim($fMatches[1], '@');
            $queryStr = trim(preg_replace('/\bfrom:(@?[^\s]+)/iu', '', $queryStr));
        }

        // 5. in:([#]?[^\s]+)
        if ($channelParam === '' && preg_match('/\bin:([#]?[^\s]+)/iu', $queryStr, $inMatches)) {
            $isDirectSyntax = false;
            $channelParam = ltrim($inMatches[1], '#');
            $queryStr = trim(preg_replace('/\bin:([#]?[^\s]+)/iu', '', $queryStr));
        }

        // 6. with:(@?[^\s]+)
        if ($channelParam === '' && preg_match('/\bwith:(@?[^\s]+)/iu', $queryStr, $withMatches)) {
            $isDirectSyntax = true;
            $channelParam = ltrim($withMatches[1], '@');
            $queryStr = trim(preg_replace('/\bwith:(@?[^\s]+)/iu', '', $queryStr));
        }

        // 7. Support channel-specific search using `#channel-name` or direct message search using `@colleague-name` syntax
        // Example: `#General leave request` or `@Maria leave request` or `@Maria-Santos leave request`
        if ($channelParam === '' && preg_match('/^([#@])([^\s]+)\s*(.*)$/u', $queryStr, $matches)) {
            $isDirectSyntax = ($matches[1] === '@');
            $channelParam = $matches[2];
            $queryStr = trim($matches[3]);
        }

        return [
            'query'          => $queryStr,
            'channel'        => $channelParam,
            'is_direct'      => $isDirectSyntax,
            'from'           => $fromParam,
            'from_sender_id' => $fromSenderId,
            'has_file'       => $hasFile,
            'is_pinned'      => $isPinned,
            'days'           => $filterDays,
        ];
    }

    /** A request param as trimmed text; an array (`?channel[]=x`) or any other non-scalar is empty. */
    private static function scalarText(mixed $value): string
    {
        return is_string($value) || is_int($value) || is_float($value) ? trim((string)$value) : '';
    }
}
