<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ServisFotoDiagnosaController extends Controller
{
    public function __invoke(Servis $servis, int $index): Response
    {
        Gate::authorize('view', $servis);

        $paths = $servis->foto_diagnosa_paths ?? [];
        $path = $paths[$index] ?? null;

        return $this->respondWithStorageFile(is_string($path) ? $path : null);
    }
}
