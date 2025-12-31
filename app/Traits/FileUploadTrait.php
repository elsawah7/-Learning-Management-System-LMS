<?php

namespace App\Traits;

trait FileUploadTrait
{
    public function uploadFile($file, $folder, $existingFile = null)
    {
        if ($file) {
            //define the target directory
            $targetFolder = public_path('upload/' . $folder);

            //ensure the folder exists

            if (!file_exists($targetFolder)) { 
                mkdir($targetFolder, 0755, true);
            }
            //delete existing file if present
            if ($existingFile && file_exists(public_path(parse_url($existingFile, PHP_URL_PATH)))) {
                unlink(public_path(parse_url($existingFile, PHP_URL_PATH)));
            }
            //generate a unique file name
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            //move the file to the target directory
            $file->move($targetFolder, $fileName);
            //return the full public URL of the uploaded file
            return url('upload/' . $folder . '/' . $fileName);
        }
        return $existingFile;
    }
}
