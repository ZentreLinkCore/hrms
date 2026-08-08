<?php

namespace App\Handlers\Employee;

use App\Handlers\Handler;
use App\Models\Account;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;
use Exception;

class UpdateProfileImageHandler extends Handler
{
    public static function execute($request)
    {
        $userId = Auth::id();
        $user = Account::find($userId);

        if (!$user) {
            throw new Exception('User account not found.');
        }

        // Handle Image Removal
        if ($request->has('remove') && $request->boolean('remove')) {
            $oldProfileImage = $user->pic;
            $user->pic = null;
            $user->save();

            $mnameStr = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';
            TransLog::logAction(
                'Profile image for ' . $user->lname . ', ' . $user->fname . ' ' . $mnameStr . ' removed.',
                $oldProfileImage,
                '',
                'Employee Access',
                $request,
                1
            );

            return ['success' => true, 'message' => 'Profile image removed.'];
        }

        // Handle Image Upload
        if ($request->hasFile('pic')) {
            $file = $request->file('pic');
            $originalFilename = $file->getClientOriginalName();
            $path = 'assets/images/profile/';

            $file->move(public_path($path), $originalFilename);

            $oldProfileImage = $user->pic;
            $user->pic = $originalFilename;
            $user->save();

            $mnameStr = $user->mname ? strtoupper(substr($user->mname, 0, 1)) . '.' : '';
            TransLog::logAction(
                'Profile image for ' . $user->lname . ', ' . $user->fname . ' ' . $mnameStr . ' updated.',
                $oldProfileImage,
                $originalFilename,
                'Employee Access',
                $request,
                1
            );

            return ['success' => true, 'filename' => $originalFilename];
        }

        throw new Exception('No file uploaded or invalid profile image request.');
    }
}
