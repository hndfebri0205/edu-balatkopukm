<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                    <h1 class="text-2xl font-bold text-slate-900">Edit Materi</h1>
                    <p class="mt-1 text-sm text-slate-500">Ubah detail materi.</p>
                </div>
                <a href="{{ route('admin.materials.index') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.materials.update', $material) }}" method="POST" enctype="multipart/form-data" class="rounded-xl bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Kelas</span>
                    <select name="kelas_id" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" @selected($material->kelas_id == $k->id)>{{ $k->nama }} ({{ $k->program?->nama }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">Judul</span>
                    <input name="judul" value="{{ old('judul', $material->judul) }}" required class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">Isi</span>
                    <textarea name="isi" rows="6" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">{{ old('isi', $material->isi) }}</textarea>
                </label>

                <div class="grid gap-4 md:grid-cols-3 mt-4">
                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Pertemuan</span>
                        <input name="pertemuan" value="{{ old('pertemuan', $material->pertemuan) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Tipe</span>
                        <select name="tipe" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            <option value="video" @selected($material->tipe === 'video')>Video</option>
                            <option value="dokumen" @selected($material->tipe === 'dokumen')>Dokumen</option>
                            <option value="link" @selected($material->tipe === 'link')>Link</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Urutan</span>
                        <input name="urutan" value="{{ old('urutan', $material->urutan) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </label>
                </div>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">File (opsional)</span>
                    <input type="file" name="file" class="mt-1 w-full text-sm text-slate-600">
                    @if ($material->file)
                        <p class="mt-2 text-sm text-slate-500">File saat ini: <a href="{{ asset('storage/'.$material->file) }}" class="text-blue-600">Lihat</a></p>
                    @endif
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">URL (opsional)</span>
                    <input name="url" value="{{ old('url', $material->url) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </label>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
                    <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus materi ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
