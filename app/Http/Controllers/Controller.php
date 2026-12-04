<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

abstract class Controller
{
    /**
     * Serve a private storage file, redirecting to a temporary signed URL when supported (e.g. S3).
     */
    protected function respondWithStorageFile(?string $path): Response
    {
        if (! is_string($path) || $path === '' || $path === 'false' || $path === '0') {
            abort(404);
        }

        $disk = Storage::disk();

        if ($disk->providesTemporaryUrls()) {
            return redirect()->away($disk->temporaryUrl($path, now()->addMinutes(5)));
        }

        if (! $disk->exists($path)) {
            abort(404);
        }

        return $disk->response($path);
    }
}
