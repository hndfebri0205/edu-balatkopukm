<x-layouts.app>
<div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] mb-2">
                    Kurikulum Vokasi
                </span>
                <h1 class="text-3xl font-black text-slate-900">Manajemen Program</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 mt-1">Tambah, edit, dan kelola kategori program pelatihan Balatkop UKM.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-white px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50 transition">
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">{{ session('status') }}</div>
        @endif

        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ $editingProgram ? 'Edit Program' : 'Tambah Program Baru' }}</h2>
                    <p class="text-xs font-medium text-slate-500">Contoh: Pelatihan Digital Marketing, Tata Kelola Koperasi, Kemasan Produk.</p>
                </div>
                @if ($editingProgram)
                    <a href="{{ route('admin.program.index') }}" class="text-xs font-black text-blue-600 hover:underline">Batal edit</a>
                @endif
            </div>

            <form method="POST" action="{{ $editingProgram ? route('admin.program.update', $editingProgram) : route('admin.program.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                @if ($editingProgram)
                    @method('PUT')
                @endif

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Nama Program</label>
                    <input name="nama" value="{{ old('nama', $editingProgram?->nama) }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Nama program pelatihan..." required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Deskripsi Program</label>
                    <textarea name="deskripsi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 text-sm font-semibold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Tuliskan tujuan dan cakupan materi...">{{ old('deskripsi', $editingProgram?->deskripsi) }}</textarea>
                </div>

                <div class="md:col-span-2 flex justify-end pt-2">
                    <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        {{ $editingProgram ? 'Perbarui Program' : 'Simpan Program Baru' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- List Program -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-black text-slate-900">Daftar Program Tersedia</h2>
                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-1 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">{{ $programs->count() }} Program</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($programs as $program)
                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 shadow-[3px_3px_0px_0px_#0f172a] flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-base font-black text-slate-900">{{ $program->nama }}</h3>
                                <span class="rounded-full border border-slate-900 bg-white px-2.5 py-0.5 text-[10px] font-bold text-slate-700">
                                    {{ $program->kelas_count }} Kelas
                                </span>
                            </div>
                            <p class="text-xs font-medium text-slate-600 leading-relaxed mb-4">{{ $program->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                        </div>

                        <div class="flex items-center gap-2 pt-3 border-t-2 border-slate-200 justify-end">
                            <a href="{{ route('admin.program.index', ['edit' => $program->id]) }}" class="rounded-xl border-2 border-slate-900 bg-sky-300 hover:bg-sky-200 px-3 py-1.5 text-xs font-black text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">Edit</a>
                            <form method="POST" action="{{ route('admin.program.destroy', $program) }}" onsubmit="return confirm('Hapus program ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border-2 border-slate-900 bg-rose-400 hover:bg-rose-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
