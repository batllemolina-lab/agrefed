<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadFileController extends Controller
{
    function downloadFile($file_name){

        $file = storage_path('app/'.$file_name);
        return response()->download($file);
    }
}
