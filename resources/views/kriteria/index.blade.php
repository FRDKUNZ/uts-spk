<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black">Manajemen Kriteria</h2></x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
            <form method="POST" action="{{ route('kriteria.store') }}" class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                @csrf
                <h3 class="text-lg font-black">Tambah Kriteria</h3>
                <div class="mt-5 space-y-4">
                    <input name="nama" value="{{ old('nama') }}" placeholder="Nama kriteria" class="w-full rounded-2xl border-slate-200">
                    <input name="kode" value="{{ old('kode') }}" placeholder="Kode, contoh: C1" class="w-full rounded-2xl border-slate-200">
                    <select name="tipe" class="w-full rounded-2xl border-slate-200">
                        <option value="benefit">Benefit</option>
                        <option value="cost">Cost</option>
                    </select>
                    @if ($errors->any()) <p class="text-sm text-red-600">{{ $errors->first() }}</p> @endif
                    <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 font-bold text-white">Simpan</button>
                </div>
            </form>

            <div class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                <h3 class="text-lg font-black">Daftar Kriteria</h3>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wider text-slate-500">
                            <tr><th class="py-3">Kode</th><th>Nama</th><th>Tipe</th><th>Bobot AHP</th><th>Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kriteria as $item)
                                <tr>
                                    <td class="py-3"><input form="update-kriteria-{{ $item->id }}" name="kode" value="{{ $item->kode }}" class="w-20 rounded-xl border-slate-200 text-sm"></td>
                                    <td><input form="update-kriteria-{{ $item->id }}" name="nama" value="{{ $item->nama }}" class="w-full rounded-xl border-slate-200 text-sm"></td>
                                    <td>
                                        <select form="update-kriteria-{{ $item->id }}" name="tipe" class="rounded-xl border-slate-200 text-sm">
                                            <option value="benefit" @selected($item->tipe === 'benefit')>Benefit</option>
                                            <option value="cost" @selected($item->tipe === 'cost')>Cost</option>
                                        </select>
                                    </td>
                                    <td class="font-mono">{{ number_format($item->bobot, 6) }}</td>
                                    <td class="space-x-2 whitespace-nowrap">
                                        <button form="update-kriteria-{{ $item->id }}" class="rounded-xl bg-sky-600 px-3 py-2 text-xs font-bold text-white">Update</button>
                                        <button form="delete-kriteria-{{ $item->id }}" class="rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white" onclick="return confirm('Hapus kriteria ini?')">Hapus</button>
                                        <form id="update-kriteria-{{ $item->id }}" method="POST" action="{{ route('kriteria.update', $item) }}" class="hidden">@csrf @method('PUT')</form>
                                        <form id="delete-kriteria-{{ $item->id }}" method="POST" action="{{ route('kriteria.destroy', $item) }}" class="hidden">@csrf @method('DELETE')</form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
