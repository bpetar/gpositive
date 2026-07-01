<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class UploadController extends Controller
{
    public function store(Request $request): string
    {
        abort_unless($request->user()?->isAuthor(), 403);

        /** @var UploadedFile $file */
        $file = $request->file('file');
        $filename = $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);

        return '/uploads/'.$filename;
    }
}
