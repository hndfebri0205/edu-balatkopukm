<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-6">
            <h1 class="text-2xl font-bold text-slate-900">Buat Kelas Baru</h1>

            <form method="POST" action="{{ route('mentor.kelas.store') }}" class="grid gap-4">
                @csrf
                <label>
                    <span class="text-sm font-medium text-slate-700">Program</span>
                    <select name="program_id" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                        <option value="">Pilih program</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    <span class="text-sm font-medium text-slate-700">Nama Kelas</span>
                    <input name="nama" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                </label>

                <label>
                    <span class="text-sm font-medium text-slate-700">Deskripsi</span>
                    <textarea name="deskripsi" rows="3" class="mt-1 w-full rounded border border-slate-300 px-3 py-2"></textarea>
                </label>

                <label>
                    <span class="text-sm font-medium text-slate-700">Kapasitas</span>
                    <input type="number" name="kapasitas" value="30" min="1" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                </label>

                <label>
                    <span class="text-sm font-medium text-slate-700">Status</span>
                    <select name="status" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                        <option value="aktif">Aktif</option>
                        <option value="draft">Draft</option>
                    </select>
                </label>

                <div class="flex justify-end">
                    <button type="submit" class="rounded bg-sky-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>