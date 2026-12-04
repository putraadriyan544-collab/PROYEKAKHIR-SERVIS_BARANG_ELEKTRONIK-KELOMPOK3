<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServisFotoAwalController extends Controller
{
    public function __invoke(Servis $servis): StreamedResponse
    {
        Gate::authorize('view', $servis);

        if (! $servis->foto_awal_path || ! Storage::disk()->exists($servis->foto_awal_path)) {
            abort(404);
        }

        return Storage::disk()->response($servis->foto_awal_path);
    }
}
