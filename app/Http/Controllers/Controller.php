<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public static function upload(\Illuminate\Http\UploadedFile $file, $key, $profileId, $dir)
    {
        $path = $file->store($dir, 'public');
        if (!$path) throw new \RuntimeException('Image upload failed.');
        return $path;
    }
}
