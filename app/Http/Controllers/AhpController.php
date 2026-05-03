<?php

namespace App\Http\Controllers;

use App\Services\AhpService;
use App\Services\WpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AhpController extends Controller
{
    public function index(AhpService $ahpService): View
    {
        return view('ahp.index', $ahpService->calculate());
    }

    public function store(Request $request, AhpService $ahpService, WpService $wpService): RedirectResponse
    {
        $request->validate([
            'matrix' => ['required', 'array'],
            'matrix.*.*' => ['required', 'numeric', 'gt:0'],
        ]);

        $ahpService->saveMatrix($request->input('matrix', []));
        $result = $ahpService->syncWeightsIfConsistent();

        if (! $result['isConsistent']) {
            return back()->withInput()->with('error', 'Matriks belum konsisten. CR harus < 0.1, CR saat ini '.number_format($result['cr'], 4).'.');
        }

        $wpService->calculateAndPersist();

        return back()->with('status', 'Matriks AHP valid dan bobot kriteria berhasil diperbarui.');
    }
}
