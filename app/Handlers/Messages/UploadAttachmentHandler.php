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
        $ext = strtolower($file->getClientOriginalExtension());

        $reqType = strtolower($params['type'] ?? '');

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
        $cleanExt = $ext ?: ($type === 'image' ? 'jpg' : ($type === 'video' ? 'mp4' : ($type === 'audio' ? 'm4a' : 'dat')));
        $filename = Str::uuid()->toString() . '.' . $cleanExt;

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
