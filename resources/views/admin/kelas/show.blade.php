<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Kelola Detail Kelas (Admin)') }}
        </h2>
    </x-slot>

    <div class="min-h-full bg-[#F0F5FF] py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Hero Banner Claymorphic Blue -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <!-- Playful Decorative Circles -->
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

                <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="shield-check" class="size-3.5" />
                                <span>Kelola Kelas Administrator</span>
                            </span>
                            <span class="rounded-full border-2 border-slate-900 bg-white px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                {{ $kelas->kode_kelas }}
                            </span>
                            <span class="rounded-full border-2 border-slate-900 {{ $kelas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : 'bg-slate-200 text-slate-800' }} px-3 py-0.5 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                {{ ucfirst($kelas->status) }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white leading-tight">
                            {{ $kelas->nama }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-blue-100">
                            <span>Program: <strong class="text-white">{{ $kelas->program->nama ?? 'Balatkop UKM' }}</strong></span>
                            <span>·</span>
                            <span>Mentor: <strong class="text-white">{{ $kelas->mentor->name ?? 'Belum Ditentukan' }}</strong></span>
                            <span>·</span>
                            <span>Peserta: <strong class="text-white">{{ $kelas->enrollments->count() }}/{{ $kelas->kapasitas }}</strong></span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <a href="{{ route('admin.kelas.index', ['edit' => $kelas->id]) }}" class="inline-flex items-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-4 py-2.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="pencil-square" class="size-3.5" />
                            <span>Edit Kelas &amp; Alur</span>
                        </a>

                        <!-- Tombol Hapus Kelas Admin -->
                        <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ addslashes($kelas->nama) }}? Semua materi, tugas, kuis, dan data peserta di kelas ini akan terhapus secara permanen.');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-4 py-2.5 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                <span>Hapus Kelas</span>
                            </button>
                        </form>

                        <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="arrow-left" class="size-3.5" />
                            <span>Daftar Kelas</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Alerts -->
            @if (session('status'))
                <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 text-center font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-center gap-2">
                        <flux:icon name="check-circle" class="size-5" />
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    <p class="font-black text-sm mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tabs Claymorphic Navigation -->
            <div x-data="{ tab: 'konten' }" class="space-y-6">
                <div class="flex flex-wrap gap-2.5 sm:gap-3">
                    <button type="button" @click="tab = 'konten'" :class="tab === 'konten' ? 'bg-blue-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-white text-slate-800 hover:bg-slate-50 shadow-[2px_2px_0px_0px_#0f172a]'" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-black transition-all">
                        <flux:icon name="book-open" class="size-4" />
                        <span>Alur Konten Pembelajaran</span>
                    </button>
                    <button type="button" @click="tab = 'kelola'" :class="tab === 'kelola' ? 'bg-blue-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-white text-slate-800 hover:bg-slate-50 shadow-[2px_2px_0px_0px_#0f172a]'" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-black transition-all">
                        <flux:icon name="plus-circle" class="size-4" />
                        <span>Kelola &amp; Tambah Konten</span>
                    </button>
                    <button type="button" @click="tab = 'peserta'" :class="tab === 'peserta' ? 'bg-blue-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-white text-slate-800 hover:bg-slate-50 shadow-[2px_2px_0px_0px_#0f172a]'" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-black transition-all">
                        <flux:icon name="user-group" class="size-4" />
                        <span>Peserta Terdaftar ({{ $kelas->enrollments->count() }})</span>
                    </button>
                </div>

                <!-- TAB 1: KONTEN PEMBELAJARAN (ACCORDION ALUR LENGKAP) -->
                <div x-show="tab === 'konten'" class="space-y-5">
                    @php
                        $materiPembelajaran = $kelas->materis->reject(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:') || str_starts_with(strtolower($materi->judul), 'evaluasi:'))->values();
                        $diskusiKelas = $kelas->materis->filter(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:'))->values();
                        $evaluasiKelas = $kelas->materis->filter(fn ($materi) => str_starts_with(strtolower($materi->judul), 'evaluasi:'))->values();
                        $pretests = $kelas->quizzes->where('tipe', 'pretest')->values();
                        $posttests = $kelas->quizzes->where('tipe', 'posttest')->values();
                    @endphp

                    <!-- 1. Presensi -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="calendar" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">1. Presensi &amp; Kehadiran</span>
                                    <span class="block text-xs font-medium text-slate-500">Sesi kehadiran pertemuan kelas</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $kelas->absensis->count() }} Sesi
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                            @if ($kelas->absensis->isEmpty())
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                    Belum ada sesi presensi yang dibuat untuk kelas ini.
                                </div>
                            @else
                                <div class="grid gap-3">
                                    @foreach ($kelas->absensis as $session)
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                                            <div class="space-y-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="rounded-full border border-slate-900 bg-emerald-200 px-2.5 py-0.5 text-[10px] font-black text-slate-950">
                                                        Pertemuan {{ $session->pertemuan }}
                                                    </span>
                                                    <h3 class="text-sm font-black text-slate-900">Daftar Hadir Sesi</h3>
                                                    <x-creator-badge :creator="$session->creator" />
                                                </div>
                                                <p class="text-xs font-medium text-slate-600">Waktu: {{ $session->mulai?->translatedFormat('d M Y, H:i') ?? '-' }} s/d {{ $session->selesai?->translatedFormat('H:i') ?? '-' }}</p>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                <a href="{{ route('admin.absensi.show', $session) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-3 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <flux:icon name="eye" class="size-3.5" />
                                                    <span>Lihat Rekap</span>
                                                </a>
                                                <a href="{{ route('admin.absensi.edit', $session) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <flux:icon name="pencil-square" class="size-3.5" />
                                                    <span>Edit</span>
                                                </a>
                                                <form method="POST" action="{{ route('admin.absensi.destroy', $session) }}" onsubmit="return confirm('Yakin ingin menghapus sesi presensi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                        <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 2. Pretest -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="academic-cap" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">2. Pretest Pembelajaran</span>
                                    <span class="block text-xs font-medium text-slate-500">Evaluasi awal kompetensi peserta</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $pretests->count() }} Pretest
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                            @if ($pretests->isEmpty())
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                    Belum ada soal Pretest. Tambahkan melalui tab <strong>Kelola &amp; Tambah Konten</strong>.
                                </div>
                            @else
                                <div class="grid gap-3">
                                    @foreach ($pretests as $quiz)
                                        <div x-data="{ editing: false }" class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 sm:p-5 shadow-[2px_2px_0px_0px_#0f172a] space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="space-y-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h3 class="text-base font-black text-slate-900">{{ $quiz->judul }}</h3>
                                                        <span class="rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">Pretest</span>
                                                        <span class="rounded-full border border-slate-900 {{ $quiz->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : 'bg-slate-200 text-slate-800' }} px-2 py-0.2 text-[10px] font-black uppercase">
                                                            {{ ucfirst($quiz->status) }}
                                                        </span>
                                                        <x-creator-badge :creator="$quiz->creator" />
                                                    </div>
                                                    @if ($quiz->deskripsi)
                                                        <p class="text-xs font-medium text-slate-600 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                                    @endif
                                                    <p class="text-[11px] font-bold text-slate-500">Durasi: {{ $quiz->waktu_pengerjaan }} Menit · Nilai Maks: {{ $quiz->nilai_maksimal }} Poin</p>
                                                    @if ($quiz->url)
                                                        <div class="pt-1">
                                                            <a href="{{ $quiz->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-amber-300 px-2.5 py-1 text-xs font-black text-slate-950 hover:bg-amber-200">
                                                                <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                                                                <span>Link Google Form / Classroom: {{ Str::limit($quiz->url, 45) }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0">
                                                    <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                        <flux:icon name="pencil-square" class="size-3.5" />
                                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.kelas.quiz.destroy', [$kelas, $quiz]) }}" onsubmit="return confirm('Yakin ingin menghapus quiz ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                            <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <x-quiz-proof-list :quiz="$quiz" />

                                            <!-- Inline Edit Mode -->
                                            <div x-show="editing" style="display: none;" class="mt-4 rounded-2xl border-2 border-slate-900 bg-white p-5 shadow-[2px_2px_0px_0px_#0f172a]">
                                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Edit Pretest</h4>
                                                <form method="POST" action="{{ route('admin.kelas.quiz.update', [$kelas, $quiz]) }}" class="grid gap-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="judul" value="{{ $quiz->judul }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Judul Pretest" required>
                                                    <textarea name="deskripsi" rows="2" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Deskripsi/instruksi">{{ $quiz->deskripsi }}</textarea>
                                                    <input type="url" name="url" value="{{ $quiz->url }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Link Google Form / Google Classroom">
                                                    
                                                    <div class="grid gap-3 sm:grid-cols-3">
                                                        <input type="hidden" name="tipe" value="pretest">
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Durasi (Menit)</label>
                                                            <input type="number" name="waktu_pengerjaan" min="5" max="300" value="{{ $quiz->waktu_pengerjaan }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Nilai Maksimal</label>
                                                            <input type="number" name="nilai_maksimal" min="1" max="1000" value="{{ $quiz->nilai_maksimal }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Status</label>
                                                            <select name="status" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                                <option value="draft" {{ $quiz->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                                <option value="aktif" {{ $quiz->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="selesai" {{ $quiz->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 3. Pembelajaran Mandiri (Materi) -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="book-open" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">3. Pembelajaran Mandiri (Materi)</span>
                                    <span class="block text-xs font-medium text-slate-500">Bahan ajar modul, slide, video, dan dokumen</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $materiPembelajaran->count() }} Materi
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900">
                            @if ($materiPembelajaran->isEmpty())
                                <div class="p-5 sm:p-6">
                                    <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                        Belum ada materi pembelajaran yang diunggah.
                                    </div>
                                </div>
                            @else
                                <div class="divide-y divide-slate-200">
                                    @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                                        <div x-data="{ editing: false }" class="p-5 sm:p-6 space-y-3 bg-white">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="min-w-0 space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                                                            Pertemuan {{ $materi->pertemuan }} · {{ strtoupper($materi->tipe) }}
                                                        </span>
                                                        <x-creator-badge :creator="$materi->creator" />
                                                    </div>
                                                    <h3 class="text-base font-black text-slate-900 leading-snug">{{ $materi->judul }}</h3>
                                                    @if (trim((string) $materi->isi) !== '')
                                                        <div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700">{!! $materi->formattedIsiHtml() !!}</div>
                                                    @endif
                                                </div>

                                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                    <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                        <flux:icon name="pencil-square" class="size-3.5" aria-hidden="true" />
                                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.kelas.materi.destroy', [$kelas, $materi]) }}" onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                            <flux:icon name="trash" class="size-3.5 text-rose-700" aria-hidden="true" />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <x-media-preview :item="$materi" :collapsible="true" :open="true" />

                                            <!-- Inline Edit Mode -->
                                            <div x-show="editing" style="display: none;" class="mt-4 rounded-xl border border-slate-300 bg-slate-50 p-5">
                                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Edit Materi</h4>
                                                <form method="POST" action="{{ route('admin.kelas.materi.update', [$kelas, $materi]) }}" enctype="multipart/form-data" class="grid gap-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="judul" value="{{ $materi->judul }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900" required>
                                                    <textarea name="isi" rows="3" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900">{{ $materi->isi }}</textarea>
                                                    <div class="grid gap-3 sm:grid-cols-2">
                                                        <input type="number" name="pertemuan" value="{{ $materi->pertemuan }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900" placeholder="Pertemuan" required>
                                                        <select name="tipe" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900" required>
                                                            <option value="pdf" {{ $materi->tipe === 'pdf' ? 'selected' : '' }}>PDF</option>
                                                            <option value="ppt" {{ $materi->tipe === 'ppt' ? 'selected' : '' }}>PPT / Slides</option>
                                                            <option value="video" {{ $materi->tipe === 'video' ? 'selected' : '' }}>Video</option>
                                                            <option value="artikel" {{ $materi->tipe === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                                            <option value="link" {{ $materi->tipe === 'link' ? 'selected' : '' }}>Tautan Link</option>
                                                        </select>
                                                    </div>
                                                    <input type="file" name="file" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900">
                                                    <input type="url" name="url" value="{{ $materi->url }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900" placeholder="https://...">
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 4. Diskusi -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="chat-bubble-left-right" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">4. Forum Diskusi Kelas</span>
                                    <span class="block text-xs font-medium text-slate-500">Topik tanya jawab interaktif</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $diskusiKelas->count() }} Topik
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900">
                            @if ($diskusiKelas->isEmpty())
                                <div class="p-5 sm:p-6">
                                    <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500 space-y-3">
                                        <p>Belum ada topik diskusi. Buat topik melalui tab <strong>Kelola &amp; Tambah Konten</strong>.</p>
                                        <div>
                                            <button type="button" @click="tab = 'kelola'" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-400 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] transition-all cursor-pointer">
                                                <flux:icon name="plus-circle" class="size-3.5" />
                                                <span>Buka Topik Diskusi Baru</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="divide-y divide-slate-200">
                                    @foreach ($diskusiKelas as $diskusi)
                                        <x-diskusi-thread
                                            :kelas="$kelas"
                                            :diskusi="$diskusi"
                                            :can-manage="true"
                                            :update-route="route('admin.kelas.materi.update', [$kelas, $diskusi])"
                                            :destroy-route="route('admin.kelas.materi.destroy', [$kelas, $diskusi])"
                                        />
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 5. Post Test -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-purple-50/70 p-5 font-black text-slate-900 transition hover:bg-purple-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-purple-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="document-check" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">5. Post Test Pembelajaran</span>
                                    <span class="block text-xs font-medium text-slate-500">Evaluasi pencapaian akhir kompetensi</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-purple-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $posttests->count() }} Post Test
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                            @if ($posttests->isEmpty())
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                    Belum ada soal Post Test. Tambahkan melalui tab <strong>Kelola &amp; Tambah Konten</strong>.
                                </div>
                            @else
                                <div class="grid gap-3">
                                    @foreach ($posttests as $quiz)
                                        <div x-data="{ editing: false }" class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 sm:p-5 shadow-[2px_2px_0px_0px_#0f172a] space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="space-y-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h3 class="text-base font-black text-slate-900">{{ $quiz->judul }}</h3>
                                                        <span class="rounded-full border border-slate-900 bg-purple-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">Post Test</span>
                                                        <span class="rounded-full border border-slate-900 {{ $quiz->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : 'bg-slate-200 text-slate-800' }} px-2 py-0.2 text-[10px] font-black uppercase">
                                                            {{ ucfirst($quiz->status) }}
                                                        </span>
                                                        <x-creator-badge :creator="$quiz->creator" />
                                                    </div>
                                                    @if ($quiz->deskripsi)
                                                        <p class="text-xs font-medium text-slate-600 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                                    @endif
                                                    <p class="text-[11px] font-bold text-slate-500">Durasi: {{ $quiz->waktu_pengerjaan }} Menit · Nilai Maks: {{ $quiz->nilai_maksimal }} Poin</p>
                                                    @if ($quiz->url)
                                                        <div class="pt-1">
                                                            <a href="{{ $quiz->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-amber-300 px-2.5 py-1 text-xs font-black text-slate-950 hover:bg-amber-200">
                                                                <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                                                                <span>Link Google Form / Classroom: {{ Str::limit($quiz->url, 45) }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0">
                                                    <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                        <flux:icon name="pencil-square" class="size-3.5" />
                                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.kelas.quiz.destroy', [$kelas, $quiz]) }}" onsubmit="return confirm('Yakin ingin menghapus quiz ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                            <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <x-quiz-proof-list :quiz="$quiz" />

                                            <!-- Inline Edit Mode -->
                                            <div x-show="editing" style="display: none;" class="mt-4 rounded-2xl border-2 border-slate-900 bg-white p-5 shadow-[2px_2px_0px_0px_#0f172a]">
                                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Edit Post Test</h4>
                                                <form method="POST" action="{{ route('admin.kelas.quiz.update', [$kelas, $quiz]) }}" class="grid gap-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="judul" value="{{ $quiz->judul }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Judul Post Test" required>
                                                    <textarea name="deskripsi" rows="2" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Deskripsi/instruksi">{{ $quiz->deskripsi }}</textarea>
                                                    <input type="url" name="url" value="{{ $quiz->url }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" placeholder="Link Google Form / Google Classroom">
                                                    
                                                    <div class="grid gap-3 sm:grid-cols-3">
                                                        <input type="hidden" name="tipe" value="posttest">
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Durasi (Menit)</label>
                                                            <input type="number" name="waktu_pengerjaan" min="5" max="300" value="{{ $quiz->waktu_pengerjaan }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Nilai Maksimal</label>
                                                            <input type="number" name="nilai_maksimal" min="1" max="1000" value="{{ $quiz->nilai_maksimal }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Status</label>
                                                            <select name="status" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                                <option value="draft" {{ $quiz->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                                <option value="aktif" {{ $quiz->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="selesai" {{ $quiz->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 6. Evaluasi -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-amber-50/70 p-5 font-black text-slate-900 transition hover:bg-amber-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="star" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">6. Evaluasi Pelatihan</span>
                                    <span class="block text-xs font-medium text-slate-500">Kuesioner evaluasi mutu dan Google Form</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $evaluasiKelas->count() }} Evaluasi
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                            @if ($evaluasiKelas->isEmpty())
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                    Belum ada instrumen evaluasi yang diunggah.
                                </div>
                            @else
                                <div class="grid gap-3">
                                    @foreach ($evaluasiKelas as $evaluasi)
                                        <div x-data="{ editing: false }" class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 sm:p-5 shadow-[2px_2px_0px_0px_#0f172a] space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="space-y-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h3 class="text-base font-black text-slate-900">{{ preg_replace('/^Evaluasi:\s*/i', '', $evaluasi->judul) }}</h3>
                                                        <x-creator-badge :creator="$evaluasi->creator" />
                                                    </div>
                                                    @if ($evaluasi->isi)
                                                        <p class="text-xs font-medium text-slate-600 line-clamp-2">{{ $evaluasi->isi }}</p>
                                                    @endif
                                                    @if ($evaluasi->url)
                                                        <div class="pt-1">
                                                            <a href="{{ $evaluasi->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-amber-300 px-2.5 py-1 text-xs font-black text-slate-950 hover:bg-amber-200">
                                                                <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                                                                <span>Link Google Form: {{ Str::limit($evaluasi->url, 45) }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0">
                                                    <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                        <flux:icon name="pencil-square" class="size-3.5" />
                                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.kelas.materi.destroy', [$kelas, $evaluasi]) }}" onsubmit="return confirm('Yakin ingin menghapus evaluasi ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                            <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Inline Edit Mode -->
                                            <div x-show="editing" style="display: none;" class="mt-4 rounded-2xl border-2 border-slate-900 bg-white p-5 shadow-[2px_2px_0px_0px_#0f172a]">
                                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Edit Evaluasi</h4>
                                                <form method="POST" action="{{ route('admin.kelas.materi.update', [$kelas, $evaluasi]) }}" class="grid gap-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="tipe" value="link">
                                                    <input type="text" name="judul" value="{{ $evaluasi->judul }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900" required>
                                                    <textarea name="isi" rows="2" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900">{{ $evaluasi->isi }}</textarea>
                                                    <input type="url" name="url" value="{{ $evaluasi->url }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900" placeholder="https://forms.gle/...">
                                                    <input type="number" name="pertemuan" value="{{ $evaluasi->pertemuan }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900" required>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>

                    <!-- 7. Penugasan -->
                    <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    <flux:icon name="clipboard-document-list" class="size-4 text-slate-950" />
                                </span>
                                <div>
                                    <span class="text-base sm:text-lg">7. Penugasan &amp; Proyek Akhir</span>
                                    <span class="block text-xs font-medium text-slate-500">Tugas yang dikumpulkan peserta</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                    {{ $kelas->tugas->count() }} Tugas
                                </span>
                                <flux:icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180 text-slate-700" />
                            </div>
                        </summary>

                        <div class="border-t-2 border-slate-900">
                            @if ($kelas->tugas->isEmpty())
                                <div class="p-5 sm:p-6">
                                    <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                        Belum ada penugasan untuk kelas ini.
                                    </div>
                                </div>
                            @else
                                <div class="divide-y divide-slate-200">
                                    @foreach ($kelas->tugas as $tugas)
                                        <div x-data="{ editing: false }" class="p-5 sm:p-6 space-y-3 bg-white">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="min-w-0 space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="rounded-full border border-slate-900 {{ $tugas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($tugas->status === 'draft' ? 'bg-amber-200 text-slate-950' : 'bg-slate-200 text-slate-800') }} px-2.5 py-0.5 text-[10px] font-black uppercase">
                                                            {{ ucfirst($tugas->status) }}
                                                        </span>
                                                        <x-creator-badge :creator="$tugas->creator" />
                                                    </div>
                                                    <h3 class="text-base font-black text-slate-900 leading-snug">{{ $tugas->judul }}</h3>
                                                    @if (trim((string) $tugas->deskripsi) !== '')
                                                        <div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700">{!! $tugas->formattedDeskripsiHtml() !!}</div>
                                                    @endif
                                                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-500 pt-0.5">
                                                        <span>Nilai Maks: {{ $tugas->nilai_maksimal }} Poin</span>
                                                        <span>·</span>
                                                        <span>Batas Waktu: {{ $tugas->deadline?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                                                        <span>·</span>
                                                        <span class="text-blue-700">Terkumpul: {{ $tugas->submissions->count() }} Tugas</span>
                                                    </div>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                    <a href="{{ route('admin.kelas.tugas.show', [$kelas, $tugas]) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-3 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                        <flux:icon name="eye" class="size-3.5" aria-hidden="true" />
                                                        <span>Periksa Pengumpulan</span>
                                                    </a>
                                                    <button type="button" @click="editing = !editing" class="inline-flex items-center gap-1 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                        <flux:icon name="pencil-square" class="size-3.5" aria-hidden="true" />
                                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.kelas.tugas.destroy', [$kelas, $tugas]) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                            <flux:icon name="trash" class="size-3.5 text-rose-700" aria-hidden="true" />
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <x-tugas-media-preview :tugas="$tugas" :collapsible="true" :open="true" />

                                            <!-- Inline Edit Mode -->
                                            <div x-show="editing" style="display: none;" class="mt-4 rounded-xl border border-slate-300 bg-slate-50 p-5">
                                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Edit Penugasan</h4>
                                                <form method="POST" action="{{ route('admin.kelas.tugas.update', [$kelas, $tugas]) }}" enctype="multipart/form-data" class="grid gap-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="judul" value="{{ $tugas->judul }}" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900" placeholder="Judul Tugas" required>
                                                    <textarea name="deskripsi" rows="3" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-900" placeholder="Instruksi tugas">{{ $tugas->deskripsi }}</textarea>
                                                    <div class="grid gap-3 sm:grid-cols-3">
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Nilai Maksimal</label>
                                                            <input type="number" name="nilai_maksimal" min="1" max="1000" value="{{ $tugas->nilai_maksimal }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Deadline</label>
                                                            <input type="datetime-local" name="deadline" value="{{ $tugas->deadline?->format('Y-m-d\TH:i') }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                        </div>
                                                        <div>
                                                            <label class="text-[10px] font-black uppercase text-slate-500">Status</label>
                                                            <select name="status" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-900" required>
                                                                <option value="aktif" @selected($tugas->status === 'aktif')>Aktif</option>
                                                                <option value="draft" @selected($tugas->status === 'draft')>Draft</option>
                                                                <option value="selesai" @selected($tugas->status === 'selesai')>Selesai</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="text-[10px] font-black uppercase text-slate-500">Ganti Lampiran Soal / Template (Opsional)</label>
                                                        <input type="file" name="file_soal" class="mt-1 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900">
                                                    </div>
                                                    <div>
                                                        <label class="text-[10px] font-black uppercase text-slate-500">Tautan YouTube / Referensi (Opsional)</label>
                                                        <input type="url" name="url" value="{{ $tugas->url }}" class="mt-1 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-900" placeholder="https://www.youtube.com/watch?v=...">
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[1.5px_1.5px_0px_0px_#0f172a]">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>
                </div>

                <!-- TAB 2: KELOLA & TAMBAH KONTEN (FORMULIR CLAYMORPHIC) -->
                <div x-show="tab === 'kelola'" style="display: none;" class="grid gap-6 md:grid-cols-2">
                    <!-- Form 1: Tambah Materi Pembelajaran -->
                    <article class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-slate-900">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="book-open" class="size-4 text-slate-950" />
                            </span>
                            <div>
                                <h4 class="text-base sm:text-lg font-black text-slate-900">Tambah Materi Pembelajaran</h4>
                                <p class="text-xs font-medium text-slate-500">Unggah bahan bacaan, PDF, PPT, atau video</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.kelas.materi.store', $kelas) }}" enctype="multipart/form-data" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Judul Materi</label>
                                <input type="text" name="judul" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Contoh: Modul 1 - Riset Pasar" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Uraian / Ringkasan Materi</label>
                                <textarea name="isi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Penjelasan materi..."></textarea>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Pertemuan Ke</label>
                                    <input type="number" name="pertemuan" min="1" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" placeholder="1" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Format Materi</label>
                                    <select name="tipe" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                        <option value="pdf">Dokumen PDF</option>
                                        <option value="ppt">Presentasi PPT</option>
                                        <option value="video">File Video</option>
                                        <option value="artikel">Artikel / Teks</option>
                                        <option value="link">Tautan Eksternal</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">File Unggahan (PDF/PPT/Video)</label>
                                <input type="file" name="file" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Tautan URL Eksternal (Opsional)</label>
                                <input type="url" name="url" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" placeholder="https://...">
                            </div>
                            <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 py-3 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="plus" class="size-4" />
                                <span>Publikasikan Materi</span>
                            </button>
                        </form>
                    </article>

                    <!-- Form 2: Tambah Penugasan -->
                    <article class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-slate-900">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="clipboard-document-list" class="size-4 text-slate-950" />
                            </span>
                            <div>
                                <h4 class="text-base sm:text-lg font-black text-slate-900">Tambah Penugasan</h4>
                                <p class="text-xs font-medium text-slate-500">Berikan tugas proyek mandiri kepada peserta</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.kelas.tugas.store', $kelas) }}" enctype="multipart/form-data" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Judul Tugas</label>
                                <input type="text" name="judul" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Contoh: Tugas Praktik BMC" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Instruksi Tugas</label>
                                <textarea name="deskripsi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Jelaskan ketentuan pengerjaan tugas..."></textarea>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-3">
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Nilai Maksimal</label>
                                    <input type="number" name="nilai_maksimal" value="100" min="1" max="1000" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Batas Pengumpulan (Deadline)</label>
                                    <input type="datetime-local" name="deadline" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Status Publikasi</label>
                                    <select name="status" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                        <option value="aktif">Aktif (Dibuka)</option>
                                        <option value="draft">Draft (Disimpan)</option>
                                        <option value="selesai">Selesai (Ditutup)</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Lampiran Soal/Template (Opsional)</label>
                                <input type="file" name="file_soal" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Tautan YouTube / Referensi (Opsional)</label>
                                <input type="url" name="url" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" placeholder="https://www.youtube.com/watch?v=... atau link dokumen">
                            </div>
                            <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 py-3 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="plus" class="size-4" />
                                <span>Publikasikan Tugas</span>
                            </button>
                        </form>
                    </article>

                    <!-- Form 3: Tambah Evaluasi -->
                    <article class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-slate-900">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="star" class="size-4 text-slate-950" />
                            </span>
                            <div>
                                <h4 class="text-base sm:text-lg font-black text-slate-900">Tambah Evaluasi Pelatihan</h4>
                                <p class="text-xs font-medium text-slate-500">Sematkan formulir umpan balik atau Google Form</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.kelas.evaluasi.store', $kelas) }}" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Judul Evaluasi</label>
                                <input type="text" name="judul" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Contoh: Evaluasi Penyelenggaraan Pelatihan" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Instruksi Pengisian</label>
                                <textarea name="isi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Petunjuk pengisian evaluasi..."></textarea>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Pertemuan Terkait</label>
                                    <input type="number" name="pertemuan" min="1" value="1" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Link Google Form Evaluasi</label>
                                    <input type="url" name="url" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" placeholder="https://forms.gle/..." required>
                                </div>
                            </div>
                            <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 py-3 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="plus" class="size-4" />
                                <span>Publikasikan Evaluasi</span>
                            </button>
                        </form>
                    </article>

                    <!-- Form 4: Tambah Quiz (Pretest / Post Test via Google Form) -->
                    <article class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-slate-900">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="pencil-square" class="size-4 text-slate-950" />
                            </span>
                            <div>
                                <h4 class="text-base sm:text-lg font-black text-slate-900">Tambah Pretest / Post Test</h4>
                                <p class="text-xs font-medium text-slate-500">Sematkan Google Form / Classroom untuk ujian peserta</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.kelas.quiz.store', $kelas) }}" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Judul Soal</label>
                                <input type="text" name="judul" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Contoh: Pretest Materi Strategi Bisnis" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Instruksi Pengerjaan</label>
                                <textarea name="deskripsi" rows="2" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Petunjuk pengerjaan soal..."></textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Tipe Ujian</label>
                                <select name="tipe" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                    <option value="pretest">Pretest (Tahap Awal)</option>
                                    <option value="posttest">Post Test (Tahap Akhir)</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Link Google Form / Google Classroom</label>
                                <input type="url" name="url" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="https://forms.gle/... atau https://classroom.google.com/..." required>
                                <p class="mt-1 text-[11px] font-bold text-slate-500">Tautan ini yang akan dibuka langsung oleh peserta saat menekan tombol "Kerjakan".</p>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Durasi Pengerjaan (Menit)</label>
                                    <input type="number" name="waktu_pengerjaan" min="5" max="300" value="60" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Nilai Maksimal</label>
                                    <input type="number" name="nilai_maksimal" min="1" max="1000" value="100" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                            </div>
                            <input type="hidden" name="status" value="aktif">
                            <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 py-3 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="plus" class="size-4" />
                                <span>Publikasikan Quiz Soal</span>
                            </button>
                        </form>
                    </article>

                    <!-- Form 5: Buka Topik Forum Diskusi -->
                    <article class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-slate-900">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="chat-bubble-left-right" class="size-4 text-slate-950" />
                            </span>
                            <div>
                                <h4 class="text-base sm:text-lg font-black text-slate-900">Buka Topik Forum Diskusi</h4>
                                <p class="text-xs font-medium text-slate-500">Mulai topik pembahasan dan ruang tanya jawab bersama peserta</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.kelas.diskusi.store', $kelas) }}" enctype="multipart/form-data" class="grid gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Topik Diskusi</label>
                                <input type="text" name="topik" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Contoh: Strategi Menghadapi Kenaikan Biaya Operasional" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-black text-slate-700">Instruksi &amp; Pemantik Diskusi</label>
                                <textarea name="isi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white" placeholder="Sampaikan pertanyaan pemantik atau panduan diskusi untuk ditanggapi oleh peserta..." required></textarea>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Pertemuan Terkait</label>
                                    <input type="number" name="pertemuan" min="1" value="1" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-black text-slate-700">Lampiran Dokumen Diskusi (Opsional)</label>
                                    <input type="file" name="file" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                                </div>
                            </div>
                            <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 py-3 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <flux:icon name="plus" class="size-4" />
                                <span>Publikasikan Topik Diskusi</span>
                            </button>
                        </form>
                    </article>
                </div>

                <!-- TAB 3: DAFTAR PESERTA -->
                <div x-show="tab === 'peserta'" style="display: none;" class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a] space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b-2 border-slate-900">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-black text-slate-900">Daftar Peserta Terdaftar</h3>
                            <p class="text-xs sm:text-sm font-medium text-slate-500">Seluruh peserta yang mengikuti pelatihan pada kelas ini.</p>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            Total: {{ $kelas->enrollments->count() }} Peserta
                        </span>
                    </div>

                    @if ($kelas->enrollments->isEmpty())
                        <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center text-xs sm:text-sm font-bold text-slate-500">
                            Belum ada peserta yang mendaftar atau bergabung ke kelas ini.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($kelas->enrollments as $enrollment)
                                <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50/40 transition-all space-y-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex size-11 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-300 font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] shrink-0 text-sm">
                                            {{ strtoupper(substr($enrollment->peserta?->name ?? '?', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-black text-sm text-slate-900 truncate">{{ $enrollment->peserta?->name ?? 'Peserta' }}</p>
                                            <p class="text-xs font-medium text-slate-500 truncate">{{ $enrollment->peserta?->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-xs font-bold pt-2 border-t border-slate-200">
                                        <span class="text-slate-500">Status Belajar:</span>
                                        <span class="rounded-full border border-slate-900 {{ $enrollment->status === 'selesai' ? 'bg-emerald-300 text-slate-950' : 'bg-sky-200 text-slate-950' }} px-2.5 py-0.5 text-[10px] font-black uppercase">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
