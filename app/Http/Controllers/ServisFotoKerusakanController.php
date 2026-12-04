<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\Servis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ServisFotoKerusakanController extends Controller
{
    public function __invoke(Servis $servis, LaporanKerusakan $laporan): Response
    {
        Gate::authorize('view', $servis);

        if ($laporan->servis_id !== $servis->id) {
            abort(404);
        }

        $user = Auth::user();
        if ($user->hasRole('pelanggan') && ! $user->hasRole('admin')) {
            abort(403);
        }

        if ($user->hasRole('teknisi') && ! $user->hasRole('admin') && $laporan->teknisi_id !== $user->id) {
            abort(403);
        }

        return $this->respondWithStorageFile($laporan->foto_path);
    }
}
