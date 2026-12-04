<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMerkRequest;
use App\Http\Requests\Admin\UpdateMerkRequest;
use App\Models\Merk;
use Illuminate\Http\RedirectResponse;

class MerkController extends Controller
{
    public function store(StoreMerkRequest $request): RedirectResponse
    {
        $merk = Merk::create([
            'platform_id' => $request->validated('platform_id'),
            'nama' => $request->validated('nama'),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', 'Merk HP berhasil ditambahkan.');
    }

    public function update(UpdateMerkRequest $request, Merk $merk): RedirectResponse
    {
        $merk->update(['nama' => $request->validated('nama')]);

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', 'Nama merk HP berhasil diperbarui.');
    }

    public function destroy(Merk $merk): RedirectResponse
    {
        if ($merk->tipeHps()->exists()) {
            return redirect()
                ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
                ->withErrors(['merk' => 'Merk HP tidak dapat dihapus karena masih memiliki tipe HP. Hapus tipe HP terkait terlebih dahulu atau nonaktifkan merk.']);
        }

        $platformId = $merk->platform_id;
        $merk->delete();

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $platformId])
            ->with('status', 'Merk HP berhasil dihapus.');
    }
}
