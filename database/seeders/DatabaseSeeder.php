<?php

namespace Database\Seeders;

use App\Models\AhpMatriks;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\AhpService;
use App\Services\WpService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $criteria = collect([
            ['nama' => 'Harga Sewa', 'kode' => 'C1', 'tipe' => 'cost', 'target_weight' => 0.20],
            ['nama' => 'Kepadatan Penduduk', 'kode' => 'C2', 'tipe' => 'benefit', 'target_weight' => 0.35],
            ['nama' => 'Aksesibilitas', 'kode' => 'C3', 'tipe' => 'benefit', 'target_weight' => 0.30],
            ['nama' => 'Tingkat Persaingan', 'kode' => 'C4', 'tipe' => 'cost', 'target_weight' => 0.15],
        ])->map(fn (array $item) => Kriteria::query()->updateOrCreate(
            ['kode' => $item['kode']],
            ['nama' => $item['nama'], 'tipe' => $item['tipe'], 'bobot' => 0]
        )->setAttribute('target_weight', $item['target_weight']));

        foreach ($criteria as $row) {
            foreach ($criteria as $col) {
                AhpMatriks::query()->updateOrCreate(
                    ['kriteria_id_1' => $row->id, 'kriteria_id_2' => $col->id],
                    ['nilai' => $row->target_weight / $col->target_weight]
                );
            }
        }

        $alternatives = collect([
            ['nama_lokasi' => 'Ruko Sudirman Corner', 'alamat' => 'Jl. Sudirman dekat kampus dan kantor'],
            ['nama_lokasi' => 'Kawasan Alun-Alun Kota', 'alamat' => 'Area pusat kota dengan arus pejalan kaki tinggi'],
            ['nama_lokasi' => 'Jalan Ringroad Utara', 'alamat' => 'Koridor kendaraan utama dekat permukiman baru'],
            ['nama_lokasi' => 'Sentra Kuliner Barat', 'alamat' => 'Kawasan kuliner ramai dengan kompetitor padat'],
        ])->map(fn (array $item) => Alternatif::query()->updateOrCreate(
            ['nama_lokasi' => $item['nama_lokasi']],
            ['alamat' => $item['alamat']]
        ));

        $scores = [
            'Ruko Sudirman Corner' => ['C1' => 6500000, 'C2' => 82, 'C3' => 88, 'C4' => 42],
            'Kawasan Alun-Alun Kota' => ['C1' => 9000000, 'C2' => 95, 'C3' => 92, 'C4' => 75],
            'Jalan Ringroad Utara' => ['C1' => 5200000, 'C2' => 70, 'C3' => 78, 'C4' => 35],
            'Sentra Kuliner Barat' => ['C1' => 7200000, 'C2' => 88, 'C3' => 84, 'C4' => 90],
        ];

        foreach ($alternatives as $alternative) {
            foreach ($criteria as $criterion) {
                Penilaian::query()->updateOrCreate(
                    ['alternatif_id' => $alternative->id, 'kriteria_id' => $criterion->id],
                    ['nilai' => $scores[$alternative->nama_lokasi][$criterion->kode]]
                );
            }
        }

        app(AhpService::class)->syncWeightsIfConsistent();
        app(WpService::class)->calculateAndPersist();
    }
}
