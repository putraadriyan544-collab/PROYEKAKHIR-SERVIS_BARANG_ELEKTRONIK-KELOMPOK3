<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ServisFotoAwalController extends Controller
{
    public function __invoke(Servis $servis): Response
    {
        Gate::authorize('view', $servis);

        return $this->respondWithStorageFile($servis->foto_awal_path);
    }
}
