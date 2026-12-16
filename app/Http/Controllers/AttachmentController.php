<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function show(Request $request, Attachment $attachment)
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($attachment->file_path), 404);

        // ?download=1 memaksa unduh, selain itu dibuka langsung di browser
        return $request->boolean('download')
            ? $disk->download($attachment->file_path, $attachment->file_name)
            : $disk->response($attachment->file_path, $attachment->file_name);
    }
}
