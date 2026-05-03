<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Services\WpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlternatifController extends Controller
{
    public function index(): View
    {
        return view('alternatif.index', [
            'alternatif' => Alternatif::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Alternatif::create($request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
        ]));

        return back()->with('status', 'Alternatif lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, Alternatif $alternatif, WpService $wpService): RedirectResponse
    {
        $alternatif->update($request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
        ]));

        $wpService->calculateAndPersist();

        return back()->with('status', 'Alternatif lokasi berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif, WpService $wpService): RedirectResponse
    {
        $alternatif->delete();
        $wpService->calculateAndPersist();

        return back()->with('status', 'Alternatif lokasi berhasil dihapus.');
    }
}
