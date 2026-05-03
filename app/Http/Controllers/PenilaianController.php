<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\WpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(): View
    {
        return view('penilaian.index', [
            'alternatif' => Alternatif::query()->with('penilaian')->orderBy('id')->get(),
            'kriteria' => Kriteria::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, WpService $wpService): RedirectResponse
    {
        $data = $request->validate([
            'nilai' => ['required', 'array'],
            'nilai.*.*' => ['required', 'numeric', 'gt:0'],
        ]);

        foreach ($data['nilai'] as $alternatifId => $criteriaValues) {
            foreach ($criteriaValues as $kriteriaId => $value) {
                Penilaian::query()->updateOrCreate(
                    ['alternatif_id' => $alternatifId, 'kriteria_id' => $kriteriaId],
                    ['nilai' => $value]
                );
            }
        }

        $wpService->calculateAndPersist();

        return back()->with('status', 'Penilaian alternatif berhasil disimpan dan ranking WP diperbarui.');
    }
}
