<?php

namespace App\Http\Controllers;

use App\Models\PengaturanQris;
use Symfony\Component\HttpFoundation\Response;

class QrisImageController extends Controller
{
    public function __invoke(): Response
    {
        $qris = PengaturanQris::query()->first();

        return $this->respondWithStorageFile($qris?->qris_path);
    }
}
