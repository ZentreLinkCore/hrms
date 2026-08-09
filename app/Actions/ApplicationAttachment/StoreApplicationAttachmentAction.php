<?php

namespace App\Actions\ApplicationAttachment;

use App\Actions\Action;
use Illuminate\Http\UploadedFile;

class StoreApplicationAttachmentAction extends Action
{
    public static function execute($app, ?UploadedFile $file, string $type): bool
    {
        if (!$file) {
            return false;
        }

        $filename = $app->docnumber . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('application/' . $type, $filename, 'public');

        $app->update(['file' => $filename]);

        return true;
    }
}
