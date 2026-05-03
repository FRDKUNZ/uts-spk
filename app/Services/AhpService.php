<?php

namespace App\Services;

use App\Models\AhpMatriks;
use App\Models\Kriteria;
use Illuminate\Support\Collection;

class AhpService
{
    private const RI = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    public function calculate(): array
    {
        $criteria = Kriteria::query()->orderBy('id')->get();
        $matrix = $this->matrix($criteria);
        $n = max($criteria->count(), 1);
        $columnSums = $this->columnSums($matrix);
        $normalized = $this->normalize($matrix, $columnSums);
        $weights = $this->rowAverages($normalized);
        $lambdaMax = $this->lambdaMax($matrix, $weights);
        $ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0;
        $ri = self::RI[$n] ?? 1.49;
        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'criteria' => $criteria,
            'matrix' => $matrix,
            'columnSums' => $columnSums,
            'normalized' => $normalized,
            'weights' => $weights,
            'lambdaMax' => $lambdaMax,
            'ci' => max(0, $ci),
            'cr' => max(0, $cr),
            'isConsistent' => $cr < 0.1,
        ];
    }

    public function syncWeightsIfConsistent(): array
    {
        $result = $this->calculate();

        if ($result['isConsistent']) {
            foreach ($result['criteria'] as $row => $criterion) {
                $criterion->update(['bobot' => $result['weights'][$row] ?? 0]);
            }
        }

        return $result;
    }

    public function saveMatrix(array $values): void
    {
        $criteria = Kriteria::query()->orderBy('id')->get();

        foreach ($criteria as $row => $rowCriterion) {
            foreach ($criteria as $col => $colCriterion) {
                $value = $row === $col ? 1.0 : (float) data_get($values, "{$rowCriterion->id}.{$colCriterion->id}", 1);

                if ($value <= 0) {
                    $value = 1.0;
                }

                AhpMatriks::query()->updateOrCreate(
                    ['kriteria_id_1' => $rowCriterion->id, 'kriteria_id_2' => $colCriterion->id],
                    ['nilai' => $value]
                );
            }
        }
    }

    private function matrix(Collection $criteria): array
    {
        $stored = AhpMatriks::query()
            ->get()
            ->keyBy(fn (AhpMatriks $item) => $item->kriteria_id_1.'-'.$item->kriteria_id_2);

        $matrix = [];
        foreach ($criteria as $rowCriterion) {
            $row = [];
            foreach ($criteria as $colCriterion) {
                if ($rowCriterion->id === $colCriterion->id) {
                    $row[] = 1.0;
                    continue;
                }

                $key = $rowCriterion->id.'-'.$colCriterion->id;
                $reverseKey = $colCriterion->id.'-'.$rowCriterion->id;
                $value = $stored[$key]->nilai ?? null;
                $reverse = $stored[$reverseKey]->nilai ?? null;
                $row[] = $value ? (float) $value : ($reverse ? 1 / (float) $reverse : 1.0);
            }
            $matrix[] = $row;
        }

        return $matrix;
    }

    private function columnSums(array $matrix): array
    {
        $n = count($matrix);
        $sums = array_fill(0, $n, 0.0);

        foreach ($matrix as $row) {
            foreach ($row as $col => $value) {
                $sums[$col] += $value;
            }
        }

        return $sums;
    }

    private function normalize(array $matrix, array $columnSums): array
    {
        return array_map(fn (array $row) => array_map(
            fn (float $value, int $col) => $columnSums[$col] > 0 ? $value / $columnSums[$col] : 0,
            $row,
            array_keys($row)
        ), $matrix);
    }

    private function rowAverages(array $normalized): array
    {
        return array_map(fn (array $row) => array_sum($row) / max(count($row), 1), $normalized);
    }

    private function lambdaMax(array $matrix, array $weights): float
    {
        if ($weights === []) {
            return 0;
        }

        $ratios = [];
        foreach ($matrix as $row) {
            $weightedSum = 0;
            foreach ($row as $col => $value) {
                $weightedSum += $value * ($weights[$col] ?? 0);
            }
            $weight = $weights[count($ratios)] ?? 0;
            $ratios[] = $weight > 0 ? $weightedSum / $weight : 0;
        }

        return array_sum($ratios) / max(count($ratios), 1);
    }
}
