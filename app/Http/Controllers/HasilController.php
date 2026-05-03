<?php

namespace App\Http\Controllers;

use App\Services\AhpService;
use App\Services\WpService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HasilController extends Controller
{
    public function index(AhpService $ahpService, WpService $wpService): View
    {
        return view('hasil.index', [
            'ahp' => $ahpService->calculate(),
            'ranking' => $wpService->calculateAndPersist(),
        ]);
    }

    public function pdf(AhpService $ahpService, WpService $wpService): Response
    {
        $pdf = Pdf::loadView('laporan.pdf', [
            'ahp' => $ahpService->calculate(),
            'ranking' => $wpService->calculateAndPersist(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-spk-lokasi-cafe.pdf');
    }
}
