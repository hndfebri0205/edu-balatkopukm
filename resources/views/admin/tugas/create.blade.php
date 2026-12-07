<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                            Admin · Penugasan Kelas
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Tambah Tugas Baru</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                            Berikan tugas dan evaluasi praktik bagi peserta kelas pelatihan dengan batas waktu pengumpulan.
                        </p>
                    </div>

                    <a href="{{ route('admin.tugas.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="arrow-left" class="size-4" />
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </section>

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="flex items-start gap-3 rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 font-black text-rose-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="exclamation-circle" class="size-5 shrink-0 text-rose-700 mt-0.5" />
                    <div>
                        <p class="text-xs sm:text-sm font-black mb-1">Periksa kembali data yang dimasukkan:</p>
                        <ul class="list-disc pl-5 text-xs font-bold space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Form Container Claymorphic --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a] max-w-4xl mx-auto">
                <div class="mb-6 flex items-center gap-3 border-b-2 border-slate-100 pb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-emerald-200 text-emerald-800 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="clipboard-document-list" class="size-6" />
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Formulir Penugasan Kelas</h2>
                        <p class="text-xs sm:text-sm font-bold text-slate-500">Isi detail instruksi tugas, batas waktu, dan kelas tujuan.</p>
                    </div>
                </div>

                <form action="{{ route('admin.tugas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- Pilih Kelas --}}
                    <div>
                        <label for="kelas_id" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Pilih Kelas Tujuan <span class="text-rose-500">*</span>
                        </label>
                        <select name="kelas_id" id="kelas_id" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>
                                    {{ $k->nama }} ({{ $k->program?->nama ?? 'Program UKM' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Judul Tugas --}}
                    <div>
                        <label for="judul" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Judul Tugas <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required placeholder="Contoh: Studi Kasus Pembuatan Laporan Keuangan Digital" class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- Deskripsi / Panduan --}}
                    <div>
                        <label for="deskripsi" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Instruksi & Deskripsi Tugas
                        </label>
                        <textarea name="deskripsi" id="deskripsi" rows="5" placeholder="Jelaskan petunjuk teknis pengerjaan, format pengumpulan file, dan kriteria penilaian..." class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi') }}</textarea>
                    </div>

                    {{-- File Soal --}}
                    <div>
                        <label for="file_soal" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            File Lembar Soal / Lampiran (Opsional)
                        </label>
                        <input type="file" name="file_soal" id="file_soal" class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-2 file:border-slate-900 file:bg-sky-200 file:text-xs file:font-black file:text-slate-900">
                        <span class="mt-1 block text-[11px] font-bold text-slate-500">Format yang didukung: PDF, Gambar, Video (MP4/WebM), DOCX, PPTX, XLSX, TXT, atau ZIP</span>
                    </div>

                    {{-- Tautan YouTube / Referensi --}}
                    <div>
                        <label for="url" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                            Tautan YouTube / Referensi (Opsional)
                        </label>
                        <input type="url" name="url" id="url" value="{{ old('url') }}" placeholder="https://www.youtube.com/watch?v=... atau link Google Drive / dokumen" class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- 3 Kolom: Deadline, Nilai Maksimal, Status --}}
                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="deadline" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Batas Akhir (Deadline) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="nilai_maksimal" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Nilai Maksimal <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="nilai_maksimal" id="nilai_maksimal" min="1" max="1000" value="{{ old('nilai_maksimal', 100) }}" required class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="status" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Status Publikasi <span class="text-rose-500">*</span>
                            </label>
                            <select name="status" id="status" class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif (Dibuka)</option>
                                <option value="draft" @selected(old('status') === 'draft')>Draft (Disimpan)</option>
                                <option value="selesai" @selected(old('status') === 'selesai')>Selesai (Ditutup)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 border-t-2 border-slate-100 pt-6">
                        <a href="{{ route('admin.tugas.index') }}" class="rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-6 py-3 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-7 py-3 text-xs sm:text-sm font-black text-white shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="check" class="size-4" />
                            <span>Simpan Tugas</span>
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</x-layouts.app>
