<?php

namespace App\Http\Controllers\admin\Compro;

use App\Http\Controllers\Controller;
use File;
use ZipArchive;
use Illuminate\Http\Request;

class ComproController extends Controller
{
    public function downloadZip()
    {
        $zip = new ZipArchive;

        $fileName = 'DIM.zip';

        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === TRUE) {
            $files = File::files(public_path('Files'));

            foreach ($files as $key => $value) {
                $relativeNameInZipFile = basename($value);
                $zip->addFile($value, $relativeNameInZipFile);
            }

            $zip->close();
        }

        return response()->download(public_path($fileName));
    }
}
