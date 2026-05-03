<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.28em] text-amber-700">SPK AHP + WP</p>
                <h2 class="text-3xl font-black tracking-tight text-slate-950">Dashboard Lokasi Cabang Cafe</h2>
            </div>
            <a href="{{ route('laporan.pdf') }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/20">Export PDF</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-4">
                <div class="rounded-3xl border border-white/70 bg-white/80 p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kriteria</p>
                    <p class="mt-3 text-4xl font-black">{{ $criteriaCount }}</p>
                </div>
                <div class="rounded-3xl border border-white/70 bg-white/80 p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Alternatif</p>
                    <p class="mt-3 text-4xl font-black">{{ $alternativeCount }}</p>
                </div>
                <div class="rounded-3xl border border-white/70 bg-white/80 p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Consistency Ratio</p>
                    <p class="mt-3 text-4xl font-black {{ $ahp['isConsistent'] ? 'text-emerald-700' : 'text-red-700' }}">{{ number_format($ahp['cr'], 4) }}</p>
                </div>
                <div class="rounded-3xl border border-amber-200 bg-amber-100/80 p-6 shadow-sm">
                    <p class="text-sm font-medium text-amber-800">Lokasi Terbaik</p>
                    <p class="mt-3 text-2xl font-black text-amber-950">{{ $best['alternatif']->nama_lokasi ?? '-' }}</p>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-[1.25fr_0.75fr]">
                <div class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <h3 class="text-xl font-black">Ranking WP</h3>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Nilai V</span>
                    </div>
                    <div class="space-y-4">
                        @forelse ($ranking as $row)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-bold">#{{ $row['ranking'] }} {{ $row['alternatif']->nama_lokasi }}</span>
                                    <span>{{ number_format($row['nilai_wp'], 6) }}</span>
                                </div>
                                <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-sky-500" style="width: {{ min(100, $row['nilai_wp'] * 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada data alternatif.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border border-white/70 bg-slate-950 p-6 text-white shadow-sm">
                    <h3 class="text-xl font-black">Bobot AHP</h3>
                    <p class="mt-1 text-sm text-slate-300">Bobot hanya disimpan otomatis ketika CR &lt; 0.1.</p>
                    <div class="mt-6 space-y-4">
                        @foreach ($ahp['criteria'] as $index => $criterion)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span>{{ $criterion->nama }}</span>
                                    <span>{{ number_format($ahp['weights'][$index] ?? $criterion->bobot, 4) }}</span>
                                </div>
                                <div class="h-2 rounded-full bg-white/10">
                                    <div class="h-full rounded-full bg-amber-400" style="width: {{ min(100, (($ahp['weights'][$index] ?? 0) * 100)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
