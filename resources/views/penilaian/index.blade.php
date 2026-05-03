<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-black">Penilaian Alternatif</h2>
            <p class="text-sm text-slate-500">Masukkan nilai asli setiap lokasi. Untuk kriteria cost, WP memakai pangkat negatif dari bobot AHP.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('penilaian.store') }}" class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="p-3">Lokasi</th>
                                @foreach ($kriteria as $criterion)
                                    <th class="p-3">{{ $criterion->nama }} <span class="lowercase text-slate-400">({{ $criterion->tipe }})</span></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($alternatif as $location)
                                @php($scores = $location->penilaian->keyBy('kriteria_id'))
                                <tr>
                                    <th class="p-3 align-top">{{ $location->nama_lokasi }}</th>
                                    @foreach ($kriteria as $criterion)
                                        <td class="p-3">
                                            <input name="nilai[{{ $location->id }}][{{ $criterion->id }}]" type="number" step="0.0001" min="0.0001" value="{{ old("nilai.{$location->id}.{$criterion->id}", $scores[$criterion->id]->nilai ?? 1) }}" class="w-32 rounded-xl border-slate-200">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($errors->any()) <p class="mt-4 text-sm text-red-600">{{ $errors->first() }}</p> @endif
                <button class="mt-6 rounded-2xl bg-slate-950 px-5 py-3 font-bold text-white">Simpan Penilaian dan Hitung WP</button>
            </form>
        </div>
    </div>
</x-app-layout>
