<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUpload
{
    public static function file_upload($path, $request_file, $file_old = '')
    {
        if ($request_file) {
            if ($file_old && Storage::exists($file_old)) {
                Storage::delete($file_old);
            }

            $file_extension = $request_file->getClientOriginalExtension();
            $file_name      = time() . '_' . Str::random(10) . '.' . $file_extension;

            Storage::disk('public')->putFileAs($path, $request_file, $file_name, 'public');

            return $path . '/' . $file_name;
        }
    }

    public static function file_delete($file_name)
    {
        $initial_path = 'public/';

        if ($file_name && Storage::exists($file_name)) {
            Storage::disk('public')->delete($file_name);
        }
    }

}
