<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\AhpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(): View
    {
        return view('kriteria.index', ['kriteria' => Kriteria::query()->orderBy('id')->get()]);
    }

    public function store(Request $request, AhpService $ahpService): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:20', 'unique:kriteria,kode'],
            'tipe' => ['required', 'in:benefit,cost'],
        ]);

        Kriteria::create($data);
        $ahpService->syncWeightsIfConsistent();

        return back()->with('status', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, Kriteria $kriterium, AhpService $ahpService): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:20', 'unique:kriteria,kode,'.$kriterium->id],
            'tipe' => ['required', 'in:benefit,cost'],
        ]);

        $kriterium->update($data);
        $ahpService->syncWeightsIfConsistent();

        return back()->with('status', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriterium, AhpService $ahpService): RedirectResponse
    {
        $kriterium->delete();
        $ahpService->syncWeightsIfConsistent();

        return back()->with('status', 'Kriteria berhasil dihapus.');
    }
}
