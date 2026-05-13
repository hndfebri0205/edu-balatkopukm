<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                    <h1 class="text-2xl font-bold text-slate-900">Edit Tugas</h1>
                    <p class="mt-1 text-sm text-slate-500">Ubah detail tugas.</p>
                </div>
                <a href="{{ route('admin.tugas.index') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali</a>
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

            <form action="{{ route('admin.tugas.update', $task) }}" method="POST" enctype="multipart/form-data" class="rounded-xl bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Kelas</span>
                    <select name="kelas_id" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" @selected($task->kelas_id == $k->id)>{{ $k->nama }} ({{ $k->program?->nama }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">Judul</span>
                    <input name="judul" value="{{ old('judul', $task->judul) }}" required class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">Deskripsi</span>
                    <textarea name="deskripsi" rows="6" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">{{ old('deskripsi', $task->deskripsi) }}</textarea>
                </label>

                <label class="block mt-4">
                    <span class="text-sm font-medium text-slate-700">File Soal (opsional)</span>
                    <input type="file" name="file_soal" class="mt-1 w-full text-sm text-slate-600">
                    @if ($task->file_soal)
                        <p class="mt-2 text-sm text-slate-500">File saat ini: <a href="{{ asset('storage/'.$task->file_soal) }}" class="text-blue-600">Lihat</a></p>
                    @endif
                </label>

                <div class="grid gap-4 md:grid-cols-3 mt-4">
                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Deadline</span>
                        <input type="date" name="deadline" value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}" required class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Nilai Maksimal</span>
                        <input name="nilai_maksimal" type="number" value="{{ old('nilai_maksimal', $task->nilai_maksimal) }}" required class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Status</span>
                        <select name="status" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            <option value="draft" @selected($task->status === 'draft')>Draft</option>
                            <option value="aktif" @selected($task->status === 'aktif')>Aktif</option>
                            <option value="selesai" @selected($task->status === 'selesai')>Selesai</option>
                        </select>
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
                    <form action="{{ route('admin.tugas.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
