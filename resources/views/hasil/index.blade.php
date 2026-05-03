<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-black">Hasil Perhitungan WP</h2>
                <p class="text-sm text-slate-500">Ranking lokasi strategis berdasarkan bobot AHP dan nilai alternatif.</p>
            </div>
            <a href="{{ route('laporan.pdf') }}" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-bold text-white">Export PDF</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (! $ahp['isConsistent'])
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">Peringatan: CR AHP saat ini {{ number_format($ahp['cr'], 4) }}, sehingga bobot belum valid secara konsistensi.</div>
            @endif

            <div class="overflow-hidden rounded-3xl border border-white/70 bg-white/90 shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-950 text-xs uppercase tracking-wider text-white">
                        <tr><th class="p-4">Ranking</th><th>Lokasi</th><th>Alamat</th><th>Nilai S</th><th>Nilai V</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($ranking as $row)
                            <tr class="{{ $row['ranking'] === 1 ? 'bg-amber-50' : '' }}">
                                <td class="p-4 text-2xl font-black">#{{ $row['ranking'] }}</td>
                                <td class="font-bold">{{ $row['alternatif']->nama_lokasi }}</td>
                                <td class="text-slate-500">{{ $row['alternatif']->alamat }}</td>
                                <td class="font-mono">{{ number_format($row['nilai_s'], 10) }}</td>
                                <td class="font-mono">{{ number_format($row['nilai_wp'], 10) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
