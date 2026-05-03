<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Hasil;
use App\Models\Kriteria;
use Illuminate\Support\Collection;

class WpService
{
    public function calculateAndPersist(): Collection
    {
        $criteria = Kriteria::query()->orderBy('id')->get();
        $alternatives = Alternatif::query()->with('penilaian')->orderBy('id')->get();

        $rows = $alternatives->map(function (Alternatif $alternative) use ($criteria) {
            $scores = $alternative->penilaian->keyBy('kriteria_id');
            $s = 1.0;

            foreach ($criteria as $criterion) {
                $raw = max((float) ($scores[$criterion->id]->nilai ?? 0), 0.0001);
                $weight = (float) $criterion->bobot;
                $power = $criterion->tipe === 'cost' ? -$weight : $weight;
                $s *= pow($raw, $power);
            }

            return ['alternatif' => $alternative, 'nilai_s' => $s, 'nilai_wp' => 0.0, 'ranking' => null];
        });

        $totalS = $rows->sum('nilai_s');
        $ranked = $rows
            ->map(fn (array $row) => array_merge($row, [
                'nilai_wp' => $totalS > 0 ? $row['nilai_s'] / $totalS : 0,
            ]))
            ->sortByDesc('nilai_wp')
            ->values()
            ->map(function (array $row, int $index) {
                $row['ranking'] = $index + 1;

                Hasil::query()->updateOrCreate(
                    ['alternatif_id' => $row['alternatif']->id],
                    [
                        'nilai_s' => $row['nilai_s'],
                        'nilai_wp' => $row['nilai_wp'],
                        'ranking' => $row['ranking'],
                    ]
                );

                return $row;
            });

        Hasil::query()
            ->whereNotIn('alternatif_id', $alternatives->pluck('id'))
            ->delete();

        return $ranked;
    }
}
