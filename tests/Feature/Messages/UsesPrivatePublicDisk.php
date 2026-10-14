<?php

namespace Tests\Feature\Messages;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * A throw-away `public` disk in its own temp folder.
 *
 * `Storage::fake('public')` always uses storage/framework/testing/disks/public and empties it on
 * every call, so two test processes running at once (parallel agents, a watcher plus a manual run)
 * delete each other's files mid-test. A folder of its own cannot collide.
 */
trait UsesPrivatePublicDisk
{
    private string $privatePublicDiskRoot = '';

    protected function usePrivatePublicDisk(): void
    {
        $this->privatePublicDiskRoot = rtrim(sys_get_temp_dir(), '/') . '/msgtest_public_' . bin2hex(random_bytes(6));
        mkdir($this->privatePublicDiskRoot, 0777, true);

        Storage::set('public', Storage::createLocalDriver(
            array_merge(config('filesystems.disks.public'), ['root' => $this->privatePublicDiskRoot])
        ));
    }

    protected function removePrivatePublicDisk(): void
    {
        if ($this->privatePublicDiskRoot !== '') {
            (new Filesystem())->deleteDirectory($this->privatePublicDiskRoot);
            $this->privatePublicDiskRoot = '';
        }
    }
}
