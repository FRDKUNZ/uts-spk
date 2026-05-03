<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black">Manajemen Alternatif Lokasi</h2></x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
            <form method="POST" action="{{ route('alternatif.store') }}" class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                @csrf
                <h3 class="text-lg font-black">Tambah Lokasi</h3>
                <div class="mt-5 space-y-4">
                    <input name="nama_lokasi" value="{{ old('nama_lokasi') }}" placeholder="Nama lokasi" class="w-full rounded-2xl border-slate-200">
                    <textarea name="alamat" rows="4" placeholder="Alamat" class="w-full rounded-2xl border-slate-200">{{ old('alamat') }}</textarea>
                    @if ($errors->any()) <p class="text-sm text-red-600">{{ $errors->first() }}</p> @endif
                    <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 font-bold text-white">Simpan</button>
                </div>
            </form>

            <div class="rounded-3xl border border-white/70 bg-white/90 p-6 shadow-sm">
                <h3 class="text-lg font-black">Daftar Alternatif</h3>
                <div class="mt-5 space-y-4">
                    @foreach ($alternatif as $item)
                        <form method="POST" action="{{ route('alternatif.update', $item) }}" class="rounded-2xl border border-slate-100 p-4">
                            @csrf @method('PUT')
                            <input name="nama_lokasi" value="{{ $item->nama_lokasi }}" class="w-full rounded-xl border-slate-200 font-semibold">
                            <textarea name="alamat" rows="2" class="mt-3 w-full rounded-xl border-slate-200 text-sm">{{ $item->alamat }}</textarea>
                            <div class="mt-3 flex gap-2">
                                <button class="rounded-xl bg-sky-600 px-4 py-2 text-sm font-bold text-white">Update</button>
                                <button form="delete-alt-{{ $item->id }}" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-bold text-white" onclick="return confirm('Hapus alternatif ini?')">Hapus</button>
                            </div>
                        </form>
                        <form id="delete-alt-{{ $item->id }}" method="POST" action="{{ route('alternatif.destroy', $item) }}" class="hidden">@csrf @method('DELETE')</form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
