<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AhpService;
use App\Services\WpService;
use Illuminate\Http\JsonResponse;

class HasilController extends Controller
{
    public function __invoke(AhpService $ahpService, WpService $wpService): JsonResponse
    {
        $ahp = $ahpService->calculate();
        $ranking = $wpService->calculateAndPersist();

        return response()->json([
            'ahp' => [
                'lambda_max' => $ahp['lambdaMax'],
                'ci' => $ahp['ci'],
                'cr' => $ahp['cr'],
                'is_consistent' => $ahp['isConsistent'],
                'weights' => $ahp['criteria']->values()->map(fn ($criterion, $index) => [
                    'id' => $criterion->id,
                    'nama' => $criterion->nama,
                    'tipe' => $criterion->tipe,
                    'bobot' => $ahp['weights'][$index] ?? 0,
                ]),
            ],
            'ranking' => $ranking->map(fn (array $row) => [
                'ranking' => $row['ranking'],
                'alternatif_id' => $row['alternatif']->id,
                'nama_lokasi' => $row['alternatif']->nama_lokasi,
                'nilai_s' => $row['nilai_s'],
                'nilai_v' => $row['nilai_wp'],
            ])->values(),
        ]);
    }
}
