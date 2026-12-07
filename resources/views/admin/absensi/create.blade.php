<x-layouts.app>
    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Header Card Claymorphic -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="plus" class="size-3.5" />
                            <span>Presensi · Tambah Sesi</span>
                        </div>
                        <h1 class="mt-2 text-2xl sm:text-3xl font-black text-slate-900">Buat Sesi Presensi Baru</h1>
                        <p class="mt-1 text-xs sm:text-sm font-bold text-slate-600">Total kelas tersedia untuk dipilih: {{ $classes->count() }} kelas</p>
                    </div>

                    <a href="{{ route('admin.absensi.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <flux:icon name="arrow-left" class="size-3.5" />
                        <span>Kembali</span>
                    </a>
                </div>
            </div>

            <!-- Form Card Claymorphic -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="mb-6 border-b-2 border-slate-900 pb-4">
                    <h2 class="text-xl font-black text-slate-900">Form Pengaturan Sesi Presensi</h2>
                    <p class="text-xs font-bold text-slate-500">Atur jadwal presensi dengan waktu mulai, deadline, dan kelas sasaran.</p>
                </div>

                <form method="POST" action="{{ route('admin.absensi.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="kelas_id" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Pilih Kelas Sasaran <span class="text-rose-500">*</span></label>
                        <select id="kelas_id" name="kelas_id" required class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden @error('kelas_id') border-rose-500 @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>{{ $kelas->nama }} ({{ $kelas->program->nama ?? 'No Program' }})</option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="pertemuan" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Pertemuan Ke <span class="text-rose-500">*</span></label>
                            <input type="number" id="pertemuan" name="pertemuan" min="1" value="{{ old('pertemuan') }}" required placeholder="Contoh: 1" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden @error('pertemuan') border-rose-500 @enderror" />
                            @error('pertemuan')
                                <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Deskripsi / Topik Pertemuan (Opsional)</label>
                            <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Contoh: Pengenalan Dasar Bisnis Online" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="mulai" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Waktu Mulai <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" id="mulai" name="mulai" value="{{ old('mulai', now('Asia/Jakarta')->format('Y-m-d\TH:i')) }}" required class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden @error('mulai') border-rose-500 @enderror" />
                            @error('mulai')
                                <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="selesai" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Waktu Selesai <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" id="selesai" name="selesai" value="{{ old('selesai', now('Asia/Jakarta')->addHours(2)->format('Y-m-d\TH:i')) }}" required class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden @error('selesai') border-rose-500 @enderror" />
                            @error('selesai')
                                <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="deadline" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Batas Jam Presensi <span class="text-rose-500">*</span></label>
                            <input type="time" id="deadline" name="deadline" value="{{ old('deadline', now('Asia/Jakarta')->addHours(2)->format('H:i')) }}" required class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden @error('deadline') border-rose-500 @enderror" />
                            @error('deadline')
                                <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-2">Status Sesi <span class="text-rose-500">*</span></label>
                        <div class="flex flex-wrap gap-3">
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="draft" @checked(old('status') === 'draft' || !old('status')) required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Draft</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="aktif" @checked(old('status') === 'aktif') required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Aktif</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="selesai" @checked(old('status') === 'selesai') required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Selesai</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t-2 border-slate-900/10 pt-5">
                        <a href="{{ route('admin.absensi.index') }}" class="rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-5 py-3 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a]">
                            Batal
                        </a>
                        <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            Simpan Sesi Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
