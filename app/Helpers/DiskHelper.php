<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class DiskHelper
{
    /**
     * Return the s3 storage disk.
     *
     * @return \Illuminate\Filesystem\FilesystemAdapter 
     */
    public static function getS3Disk()
    {
        return Storage::disk('s3');
    }

    /**
     * Return the public storage disk.
     *
     * @return \Illuminate\Filesystem\FilesystemAdapter 
     */
    public static function getPublicDisk()
    {
        return Storage::disk('public');
    }
}
