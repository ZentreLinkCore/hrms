<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadAttachmentHandler extends Handler
{
    /**
     * Content types a chat attachment may have, with the extensions each may be stored under.
     * The first extension is the default; the client's own extension is used only when it is
     * listed here for the detected type (so a voice note keeps `.m4a` even when the content
     * is sniffed as `video/mp4`). Generic container types (zip, OLE, plain text) have no
     * default: they are accepted only under one of their listed extensions.
     * Nothing executable or browser-active (php, html, svg, js) appears here.
     */
    private const ALLOWED_TYPES = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
        'image/webp' => ['webp'],
        'image/heic' => ['heic'],
        'image/heif' => ['heif', 'heic'],
        'image/bmp' => ['bmp'],
        'video/mp4' => ['mp4', 'm4v', 'm4a'],
        'video/quicktime' => ['mov'],
        'video/3gpp' => ['3gp'],
        'video/webm' => ['webm'],
        'video/x-matroska' => ['mkv'],
        'video/x-msvideo' => ['avi'],
        'audio/mpeg' => ['mp3'],
        'audio/mp4' => ['m4a', 'mp4'],
        'audio/x-m4a' => ['m4a'],
        'audio/aac' => ['aac'],
        'audio/x-aac' => ['aac'],
        'audio/wav' => ['wav'],
        'audio/x-wav' => ['wav'],
        'audio/wave' => ['wav'],
        'audio/ogg' => ['ogg', 'opus'],
        'audio/opus' => ['opus'],
        'audio/x-caf' => ['caf'],
        'audio/webm' => ['weba', 'webm'],
        'audio/3gpp' => ['3gp'],
        'application/pdf' => ['pdf'],
        'application/vnd.ms-excel' => ['xls'],
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['xlsx'],
        'application/msword' => ['doc'],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx'],
        'application/vnd.ms-powerpoint' => ['ppt'],
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => ['pptx'],
        'text/csv' => ['csv'],
    ];

    /** Types finfo reports for Office and text files; accepted only under these extensions. */
    private const GENERIC_TYPES = [
        'application/zip' => ['xlsx', 'docx', 'pptx'],
        'application/x-ole-storage' => ['xls', 'doc', 'ppt'],
        'application/cdfv2' => ['xls', 'doc', 'ppt'],
        'application/vnd.ms-office' => ['xls', 'doc', 'ppt'],
        'application/csv' => ['csv'],
        'text/plain' => ['csv', 'txt'],
    ];

    /**
     * Every content type the upload endpoint accepts (used by the request validation rule).
     *
     * @return string[]
     */
    public static function allowedMimeTypes(): array
    {
        return array_merge(array_keys(self::ALLOWED_TYPES), array_keys(self::GENERIC_TYPES));
    }

    /**
     * The extension to store the file under, from its detected content type, or null when the
     * type is not allowed. The client's file name never decides the stored extension.
     */
    private static function resolveExtension(UploadedFile $file): ?string
    {
        $mime = strtolower((string) $file->getMimeType());
        $clientExt = strtolower($file->getClientOriginalExtension());

        if (isset(self::ALLOWED_TYPES[$mime])) {
            $allowed = self::ALLOWED_TYPES[$mime];

            return in_array($clientExt, $allowed, true) ? $clientExt : $allowed[0];
        }

        if (isset(self::GENERIC_TYPES[$mime]) && in_array($clientExt, self::GENERIC_TYPES[$mime], true)) {
            return $clientExt;
        }

        return null;
    }

    /**
     * Store uploaded file in public storage disk under 'messages'.
     *
     * @param  array  $params  ['file' => UploadedFile]
     * @return array
     * @throws \Exception
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        /** @var UploadedFile|null $file */
        $file = $params['file'] ?? null;

        if (!$file || !($file instanceof UploadedFile) || !$file->isValid()) {
            throw new \Exception('A valid file must be provided', 422);
        }

        // 100MB limit
        $maxSizeBytes = 100 * 1024 * 1024;
        if ($file->getSize() > $maxSizeBytes) {
            throw new \Exception('File size exceeds the 100MB limit', 422);
        }

        $originalName = $file->getClientOriginalName() ?: ('file_' . time());
        $mime = strtolower($file->getMimeType() ?: '');

        // The stored extension comes from the detected content type, never from the client's
        // file name: an upload is data and must not be able to name itself `.php`.
        $ext = self::resolveExtension($file);
        if ($ext === null) {
            throw new \Exception('This file type is not allowed.', 422);
        }

        // A free-form hint from the request: anything but a string (type[]=x) is a bad request, not a crash.
        $reqTypeParam = $params['type'] ?? '';
        if (!is_string($reqTypeParam)) {
            throw new \Exception('Invalid attachment type.', 422);
        }
        $reqType = strtolower($reqTypeParam);

        // Categorize attachment type matching existing table column values
        if (
            str_starts_with($mime, 'image/') ||
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic', 'bmp', 'svg'])
        ) {
            $type = 'image';
        } elseif (
            $reqType === 'audio' ||
            $reqType === 'voice' ||
            str_starts_with($mime, 'audio/') ||
            in_array($ext, ['m4a', 'aac', 'mp3', 'wav', 'ogg', 'caf', 'opus']) ||
            str_contains(strtolower($originalName), '.m4a') ||
            str_contains(strtolower($originalName), '.mp3') ||
            str_contains(strtolower($originalName), '.wav') ||
            str_contains(strtolower($originalName), '.aac') ||
            str_contains(strtolower($originalName), 'voice_note') ||
            str_contains(strtolower($originalName), 'voice note')
        ) {
            $type = 'audio';
        } elseif (
            str_starts_with($mime, 'video/') ||
            in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm', '3gp'])
        ) {
            $type = 'video';
        } elseif ($mime === 'application/pdf' || $ext === 'pdf') {
            $type = 'pdf';
        } elseif (
            in_array($ext, ['xls', 'xlsx', 'csv']) ||
            str_contains($mime, 'spreadsheet') ||
            str_contains($mime, 'excel')
        ) {
            $type = 'excel';
        } else {
            $type = 'file';
        }

        // Format readable file size
        $bytes = $file->getSize();
        if ($bytes >= 1048576) {
            $sizeStr = number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            $sizeStr = number_format($bytes / 1024, 0) . ' KB';
        } else {
            $sizeStr = $bytes . ' B';
        }

        // Store file in local storage disk 'public' under 'messages'
        $filename = Str::uuid()->toString() . '.' . $ext;

        $storedPath = $file->storeAs('messages', $filename, 'public');
        if (!$storedPath) {
            throw new \Exception('Failed to save file to local storage', 500);
        }

        // Stored relative to web root via the public storage symlink
        $relativePath = 'storage/' . $storedPath;
        $url = asset($relativePath);

        return [
            'name' => $originalName,
            'size' => $sizeStr,
            'type' => $type,
            'path' => $relativePath,
            'url'  => $url,
        ];
    }
}
