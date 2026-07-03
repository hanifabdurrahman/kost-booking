<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function show($path)
    {
        $filePath = "private/" . $path;

        if (!Storage::exists($filePath)) {
            abort(404, "File not found");
        }

        return response()->file(storage_path("app/" . $filePath));
    }
}