<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Presensi Mentor</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Buat Sesi Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">Jumlah kelas yang dapat dipilih: {{ $classes->count() }}</p>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Langkah Berikutnya</h2>
                <p class="mt-2 text-sm text-slate-600">Gunakan tombol di bawah untuk membuka form pembuatan sesi presensi.</p>
                <div class="mt-4">
                    <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center rounded-none border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <flux:icon name="arrow-left" class="mr-2 size-4" />
                        Kembali ke Daftar Presensi
                    </a>
                </div>
            </section>

                <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-slate-900">Buat Sesi Presensi</h2>
                    <p class="mt-2 text-sm text-slate-600">Atur jadwal presensi dengan waktu mulai, deadline, dan kelas tujuan.</p>

                    <form method="POST" action="{{ route('mentor.absensi.store') }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="kelas_id" class="block text-sm font-semibold text-slate-900">Pilih Kelas <span class="text-red-500">*</span></label>
                            <select id="kelas_id" name="kelas_id" required class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('kelas_id') border-red-500 @enderror">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classes as $kelas)
                                    <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="pertemuan" class="block text-sm font-semibold text-slate-900">Pertemuan Ke <span class="text-red-500">*</span></label>
                                <input type="number" id="pertemuan" name="pertemuan" min="1" value="{{ old('pertemuan') }}" required class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('pertemuan') border-red-500 @enderror" />
                                @error('pertemuan')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deskripsi" class="block text-sm font-semibold text-slate-900">Deskripsi (Opsional)</label>
                                <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('deskripsi') border-red-500 @enderror" placeholder="Topik atau catatan..." />
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="mulai" class="block text-sm font-semibold text-slate-900">Waktu Mulai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" id="mulai" name="mulai" value="{{ old('mulai', now('Asia/Jakarta')->format('Y-m-d\TH:i')) }}" required class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('mulai') border-red-500 @enderror" />
                                @error('mulai')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="selesai" class="block text-sm font-semibold text-slate-900">Waktu Selesai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" id="selesai" name="selesai" value="{{ old('selesai', now('Asia/Jakarta')->format('Y-m-d\TH:i')) }}" required class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('selesai') border-red-500 @enderror" />
                                @error('selesai')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deadline" class="block text-sm font-semibold text-slate-900">Deadline Presensi <span class="text-red-500">*</span></label>
                                <input type="time" id="deadline" name="deadline" value="{{ old('deadline', '07:30') }}" required class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('deadline') border-red-500 @enderror" />
                                @error('deadline')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-900 mb-2">Status <span class="text-red-500">*</span></label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="status" value="draft" @checked(old('status') === 'draft' || !old('status')) required class="h-4 w-4 text-emerald-600" />
                                    <span class="text-sm text-slate-700">Draft</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="status" value="aktif" @checked(old('status') === 'aktif') required class="h-4 w-4 text-emerald-600" />
                                    <span class="text-sm text-slate-700">Aktif</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="status" value="selesai" @checked(old('status') === 'selesai') required class="h-4 w-4 text-emerald-600" />
                                    <span class="text-sm text-slate-700">Selesai</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-3 border-t border-slate-200 pt-4">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Buat Sesi
                            </button>
                            <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Kembali
                            </a>
                        </div>
                    </form>
                </section>
        </div>
    </div>
</x-layouts.app>