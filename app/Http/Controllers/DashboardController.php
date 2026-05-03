<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Services\AhpService;
use App\Services\WpService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AhpService $ahpService, WpService $wpService): View
    {
        $ahp = $ahpService->calculate();
        $ranking = $wpService->calculateAndPersist();

        return view('dashboard', [
            'ahp' => $ahp,
            'ranking' => $ranking,
            'criteriaCount' => Kriteria::count(),
            'alternativeCount' => Alternatif::count(),
            'best' => $ranking->first(),
        ]);
    }
}
