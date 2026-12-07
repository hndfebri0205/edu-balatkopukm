<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            
            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                            Presensi Mengajar
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Buat Sesi Presensi Baru</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                            Atur jadwal presensi, pertemuan ke, batas deadline, dan kelas binaan yang dituju.
                        </p>
                    </div>

                    <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="arrow-left" class="size-4" />
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </section>

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a] max-w-4xl mx-auto">
                    <p class="font-black text-sm mb-1">Periksa kembali input presensi Anda:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Container --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a] max-w-4xl mx-auto">
                <div class="mb-6 flex items-center gap-3 border-b-2 border-slate-100 pb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-200 text-blue-700 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="calendar-days" class="size-6" />
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Formulir Jadwal Presensi</h2>
                        <p class="text-xs sm:text-sm font-bold text-slate-500">Isi parameter pertemuan untuk membuka presensi bagi seluruh peserta kelas.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('mentor.absensi.store') }}" class="space-y-6">
                    @csrf

                    {{-- Pilih Kelas --}}
                    <div>
                        <label for="kelas_id" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Pilih Kelas Binaan <span class="text-rose-500">*</span>
                        </label>
                        <select id="kelas_id" name="kelas_id" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-rose-500 @enderror">
                            <option value="">-- Pilih Kelas Pelatihan --</option>
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>
                                    {{ $kelas->nama }} ({{ $kelas->program->nama ?? 'Program Balatkop' }})
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pertemuan & Deskripsi --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="pertemuan" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Pertemuan Ke- <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" id="pertemuan" name="pertemuan" min="1" value="{{ old('pertemuan', 1) }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('pertemuan') border-rose-500 @enderror" placeholder="Contoh: 1" />
                            @error('pertemuan')
                                <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Deskripsi / Topik Materi (Opsional)
                            </label>
                            <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-rose-500 @enderror" placeholder="Contoh: Pengenalan Ekosistem Digital" />
                            @error('deskripsi')
                                <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Waktu Mulai, Selesai, Deadline --}}
                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="mulai" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Waktu Mulai <span class="text-rose-500">*</span>
                            </label>
                            <input type="datetime-local" id="mulai" name="mulai" value="{{ old('mulai', now('Asia/Jakarta')->format('Y-m-d\TH:i')) }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mulai') border-rose-500 @enderror" />
                            @error('mulai')
                                <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="selesai" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Waktu Selesai <span class="text-rose-500">*</span>
                            </label>
                            <input type="datetime-local" id="selesai" name="selesai" value="{{ old('selesai', now('Asia/Jakarta')->addHours(2)->format('Y-m-d\TH:i')) }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('selesai') border-rose-500 @enderror" />
                            @error('selesai')
                                <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="deadline" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Deadline Jam Presensi <span class="text-rose-500">*</span>
                            </label>
                            <input type="time" id="deadline" name="deadline" value="{{ old('deadline', now('Asia/Jakarta')->addHours(2)->format('H:i')) }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deadline') border-rose-500 @enderror" />
                            @error('deadline')
                                <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Status Sesi --}}
                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Status Sesi <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex flex-wrap gap-3">
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="aktif" @checked(old('status', 'aktif') === 'aktif') required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Aktif (Terbuka)</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="draft" @checked(old('status') === 'draft') required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Draft</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-100">
                                <input type="radio" name="status" value="selesai" @checked(old('status') === 'selesai') required class="size-4 border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" />
                                <span class="text-xs font-black text-slate-800 uppercase">Selesai</span>
                            </label>
                        </div>
                        @error('status')
                            <p class="mt-2 text-xs font-black text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 border-t-2 border-slate-100 pt-6">
                        <a href="{{ route('mentor.absensi.index') }}" class="rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-6 py-3 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-7 py-3 text-xs sm:text-sm font-black text-slate-950 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="check" class="size-4" />
                            <span>Buka Sesi Presensi</span>
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</x-layouts.app>
