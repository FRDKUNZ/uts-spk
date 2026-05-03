<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-black">Input Matriks AHP</h2>
            <p class="text-sm text-slate-500">Gunakan skala Saaty 1 sampai 9. Nilai di bawah diagonal otomatis mengikuti reciprocal.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-3xl bg-white/90 p-5 shadow-sm"><p class="text-sm text-slate-500">Lambda Max</p><p class="mt-2 text-2xl font-black">{{ number_format($lambdaMax, 6) }}</p></div>
                <div class="rounded-3xl bg-white/90 p-5 shadow-sm"><p class="text-sm text-slate-500">CI</p><p class="mt-2 text-2xl font-black">{{ number_format($ci, 6) }}</p></div>
                <div class="rounded-3xl bg-white/90 p-5 shadow-sm"><p class="text-sm text-slate-500">CR</p><p class="mt-2 text-2xl font-black {{ $isConsistent ? 'text-emerald-700' : 'text-red-700' }}">{{ number_format($cr, 6) }}</p></div>
                <div class="rounded-3xl bg-white/90 p-5 shadow-sm"><p class="text-sm text-slate-500">Status</p><p class="mt-2 text-2xl font-black">{{ $isConsistent ? 'Konsisten' : 'Tidak konsisten' }}</p></div>
            </div>

            <form method="POST" action="{{ route('ahp.store') }}" class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-center text-sm">
                        <thead>
                            <tr>
                                <th class="p-3 text-left">Kriteria</th>
                                @foreach ($criteria as $criterion)
                                    <th class="p-3">{{ $criterion->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($criteria as $rowIndex => $rowCriterion)
                                <tr>
                                    <th class="p-3 text-left">{{ $rowCriterion->nama }}</th>
                                    @foreach ($criteria as $colIndex => $colCriterion)
                                        <td class="p-2">
                                            @if ($rowIndex === $colIndex)
                                                <input name="matrix[{{ $rowCriterion->id }}][{{ $colCriterion->id }}]" value="1" readonly class="w-24 rounded-xl border-slate-200 bg-slate-100 text-center">
                                            @else
                                                <input name="matrix[{{ $rowCriterion->id }}][{{ $colCriterion->id }}]" type="number" step="0.0001" min="0.0001" value="{{ old("matrix.{$rowCriterion->id}.{$colCriterion->id}", number_format($matrix[$rowIndex][$colIndex] ?? 1, 4, '.', '')) }}" class="w-24 rounded-xl border-slate-200 text-center">
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button class="mt-6 rounded-2xl bg-slate-950 px-5 py-3 font-bold text-white">Hitung dan Simpan Bobot</button>
            </form>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                    <h3 class="text-lg font-black">Matriks Normalisasi</h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-center text-sm">
                            @foreach ($normalized as $row)
                                <tr class="border-b border-slate-100">
                                    @foreach ($row as $value)
                                        <td class="p-2 font-mono">{{ number_format($value, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
                <div class="rounded-3xl border border-white/70 bg-slate-950 p-6 text-white shadow-sm">
                    <h3 class="text-lg font-black">Eigen Vector / Bobot Prioritas</h3>
                    <div class="mt-4 space-y-3">
                        @foreach ($criteria as $index => $criterion)
                            <div class="flex items-center justify-between rounded-2xl bg-white/10 px-4 py-3">
                                <span>{{ $criterion->nama }}</span>
                                <span class="font-mono">{{ number_format($weights[$index] ?? 0, 6) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
