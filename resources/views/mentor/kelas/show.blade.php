<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#0b2158] dark:text-gray-200 leading-tight">
            {{ __('Detail Kelas') }}
        </h2>
    </x-slot>

    <!-- Header Profiling Banner (Moodle style dark blue) -->
    <div class="bg-[#0b2158] px-4 py-8 sm:py-10 text-white sm:px-6 md:px-8 lg:px-12">
        <div class="max-w-7xl mx-auto space-y-4">
            <h1 class="flex items-center gap-3 text-2xl font-bold sm:text-3xl lg:text-4xl">
                <span class="text-white/60">&raquo;</span> 
                {{ $kelas->nama }} @if($kelas->program) ({{ $kelas->program->nama }}) @endif
            </h1>
            
            <div class="flex items-center gap-2 text-sm text-white/80 font-medium">
                <a href="{{ route('mentor.dashboard') }}" class="hover:underline flex items-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </a>
                <span class="text-white/60">&rsaquo;</span>
                <a href="{{ route('mentor.kelas.index') }}" class="hover:underline shrink-0">Kursus Saya</a>
                <span class="text-white/60">&rsaquo;</span>
                <span class="shrink-0 line-clamp-1">{{ \Illuminate\Support\Str::limit($kelas->nama, 30) }}</span>
            </div>
        </div>
    </div>

    <!-- Tabs Content -->
    <div x-data="{ tab: 'konten' }" class="min-h-screen bg-slate-50">
        <!-- Tabs Container -->
        <div class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto flex items-center justify-between max-w-7xl px-4 sm:px-6 md:px-8 lg:px-12">
                <div class="flex gap-4 overflow-x-auto">
                    <button @click="tab = 'konten'" :class="tab === 'konten' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Konten</button>
                    <button @click="tab = 'kelola'" :class="tab === 'kelola' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Kelola &amp; Upload</button>
                    <button @click="tab = 'peserta'" :class="tab === 'peserta' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Peserta ({{ $kelas->enrollments->count() }})</button>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Mobile icon buttons -->
                    <div class="flex gap-2 sm:hidden">
                        <button @click="tab = 'kelola'" aria-label="Tambah Materi" title="Tambah Materi" class="inline-flex items-center justify-center w-9 h-9 rounded bg-sky-600 text-white hover:bg-sky-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        <button @click="tab = 'kelola'" aria-label="Tambah Tugas" title="Tambah Tugas" class="inline-flex items-center justify-center w-9 h-9 rounded bg-emerald-600 text-white hover:bg-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m2 0a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3.5a2 2 0 0 0-1.415.586L12 9l-1.085-1.414A2 2 0 0 0 9.5 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h2"/></svg>
                        </button>
                        <button @click="tab = 'kelola'" aria-label="Tambah Quiz" title="Tambah Quiz" class="inline-flex items-center justify-center w-9 h-9 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M12 9v6M21 12a9 9 0 1 0-18 0 9 9 0 0 0 18 0z"/></svg>
                        </button>
                        <button @click="tab = 'peserta'" aria-label="Kelola Peserta" title="Kelola Peserta" class="inline-flex items-center justify-center w-9 h-9 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 0 0-4-4h-1M9 20H4v-2a4 4 0 0 1 4-4h1m8-4a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-full bg-slate-50 py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                @if (session('status'))
                    <div class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <p class="font-semibold">Periksa input berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- TAB KONTEN (PREVIEW PESERTA) -->
                <div x-show="tab === 'konten'">
                    @php
                        $materiPembelajaran = $kelas->materis->reject(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:'))->values();
                        $diskusiKelas = $kelas->materis->filter(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:'))->values();
                        $pretests = $kelas->quizzes->where('tipe', 'pretest')->values();
                        $posttests = $kelas->quizzes->where('tipe', 'posttest')->values();
                    @endphp
                    <div class="h-auto bg-white py-8 sm:py-10 min-h-screen">
                        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">                            
                            <!-- Presensi -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Presensi</h2>
                                    </div>
                                </summary>
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                                    @if ($kelas->absensis->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Belum ada sesi presensi untuk kelas ini.</div>
                                    @else
                                        @foreach ($kelas->absensis as $session)
                                            <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                                <div class="bg-emerald-100 text-emerald-600 p-2.5 rounded shadow-sm shrink-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1 py-1">
                                                    <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">Pertemuan {{ $session->pertemuan }} · Daftar Hadir</h3>
                                                    <p class="text-[11px] text-slate-500 mt-0.5">Waktu sesi: {{ $session->mulai?->format('d M Y H:i') ?? '-' }}</p>
                                                    <div class="mt-2">
                                                        <a href="{{ route('mentor.absensi.show', $session) }}" class="text-xs text-sky-600 hover:text-sky-700 font-medium">Lihat Detail & Rekap</a>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                    <a href="{{ route('mentor.absensi.edit', $session) }}" class="text-xs font-medium text-sky-600 hover:text-sky-700">Edit</a>
                                                    <form method="POST" action="{{ route('mentor.absensi.destroy', $session) }}" onsubmit="return confirm('Yakin ingin menghapus sesi presensi ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Pretest -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Pretest</h2>
                                    </div>
                                </summary>
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                                    @if ($pretests->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada Pretest.</div>
                                    @else
                                        @foreach ($pretests as $quiz)
                                            <div x-data="{ editing: false }" class="rounded-md p-2 transition hover:bg-slate-50">
                                                <div x-show="!editing" class="flex items-start gap-4">
                                                    <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
                                                            <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z"/>
                                                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1"/>
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 py-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $quiz->judul }}</h3>
                                                            <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-orange-700">Pretest</span>
                                                        </div>
                                                        @if ($quiz->deskripsi)
                                                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                                        @endif
                                                        <p class="text-[11px] text-slate-500 mt-0.5">Durasi: {{ $quiz->waktu_pengerjaan }} menit · Nilai maks: {{ $quiz->nilai_maksimal }} · Status: {{ ucfirst($quiz->status) }}</p>
                                                    </div>
                                                    <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                        <button @click="editing = true" class="text-xs font-medium text-sky-600 hover:text-sky-700">Edit</button>
                                                        <form method="POST" action="{{ route('mentor.kelas.quiz.destroy', [$kelas, $quiz]) }}" onsubmit="return confirm('Yakin ingin menghapus quiz ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div x-show="editing" style="display: none;" class="mt-3 rounded-md border border-slate-200 bg-slate-50 p-4">
                                                    <form method="POST" action="{{ route('mentor.kelas.quiz.update', [$kelas, $quiz]) }}" class="grid gap-3">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="text" name="judul" value="{{ $quiz->judul }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $quiz->deskripsi }}</textarea>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <select name="tipe" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                                <option value="pretest" {{ $quiz->tipe === 'pretest' ? 'selected' : '' }}>Pretest</option>
                                                                <option value="posttest" {{ $quiz->tipe === 'posttest' ? 'selected' : '' }}>Post Test</option>
                                                            </select>
                                                            <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                                <option value="draft" {{ $quiz->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                                <option value="aktif" {{ $quiz->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="selesai" {{ $quiz->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                        </div>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <input type="number" name="waktu_pengerjaan" min="5" max="300" value="{{ $quiz->waktu_pengerjaan }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <input type="number" name="nilai_maksimal" min="1" max="1000" value="{{ $quiz->nilai_maksimal }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        </div>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <input type="datetime-local" name="mulai" value="{{ $quiz->mulai?->format('Y-m-d\\TH:i') }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                                            <input type="datetime-local" name="selesai" value="{{ $quiz->selesai?->format('Y-m-d\\TH:i') }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                                        </div>
                                                        <div class="flex justify-end gap-2 pt-2">
                                                            <button type="button" @click="editing = false" class="rounded bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">Batal</button>
                                                            <button type="submit" class="rounded bg-sky-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Pembelajaran mandiri -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Pembelajaran Mandiri</h2>
                                    </div>
                                </summary>

                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                                    @if ($materiPembelajaran->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada referensi maupun materi yang diunggah.</div>
                                    @else
                                        @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                                            @php
                                                // Determine icon and color based on material type
                                                $iconConfig = [
                                                    'pdf' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'],
                                                    'ppt' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'icon' => 'M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125H3.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm0 9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125H3.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm11.25-9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm0 9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6.375c-.621 0-1.125-.504-1.125-1.125v-3.75Z'],
                                                    'video' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'icon' => 'M27 6.75C27 5.505 25.995 4.5 24.75 4.5h-21C2.505 4.5 1.5 5.505 1.5 6.75v12c0 1.245 1.005 2.25 2.25 2.25h21c1.245 0 2.25-1.005 2.25-2.25v-12zm-9 6l-6-4.5v9l6-4.5z'],
                                                    'artikel' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-600', 'icon' => 'M12 6.253v13m0-13C6.504 6.232 2.118 7.924 2.118 10.319c0 2.396 4.386 4.088 9.882 4.088.9 0 1.769-.066 2.646-.15m0-13c5.496.019 9.882 1.711 9.882 4.088 0 2.376-4.386 4.066-9.882 4.088m.006 5.501c.934.074 1.851.123 2.75.12 5.384 0 9.748-1.595 9.748-3.565 0-2.834-4.716-5.181-10.423-5.181-.243 0-.484.015-.722.04m0 0c-.263-.015-.526-.023-.79-.023C6.36 16.5 2.25 18.82 2.25 21.5c0 3.5 3.612 6.5 8.25 6.5 3.263 0 6.06-1.765 7.346-4.245.673-1.542.972-3.2.972-4.991 0-.188-.007-.375-.022-.56m-4.194-11.604a23.848 23.848 0 003.909 4.882m-7.381 0a23.847 23.847 0 00-4.167-4.604'],
                                                    'link' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'icon' => 'M13.19 8.688a4.5 4.5 0 0 1 8.436 0l-3.77 2.192a2.25 2.25 0 0 0-1.897-1.03 2.25 2.25 0 0 0-1.897 1.03l-3.872-2.192zm0 7.776l3.872 2.192a2.25 2.25 0 0 0 1.897 1.03 2.25 2.25 0 0 0 1.897-1.03l3.77 2.192a4.5 4.5 0 0 1-8.436 0zM9.06 9.47l-.47.47a2.25 2.25 0 1 0 3.182 3.182l1.414-1.415M9.172 16.172a4.5 4.5 0 0 1 6.364-6.364l1.414 1.414a7.5 7.5 0 1 1-10.606 0L9.172 9.172zm9.9-3.536a2.25 2.25 0 1 0-3.182-3.182m0 0l-1.414 1.414M15.75 9.75h6m-6 3h6'],
                                                ];
                                                $currentConfig = $iconConfig[$materi->tipe] ?? $iconConfig['artikel'];
                                            @endphp
                                            <div x-data="{editing: false}" class="mb-4">
                                                <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                                    <div class="{{ $currentConfig['bg'] }} {{ $currentConfig['text'] }} p-2.5 rounded shadow-sm shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $currentConfig['icon'] }}" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 py-1">
                                                        <h3 class="text-blue-800 text-base font-semibold leading-tight">{{ $materi->judul }}</h3>
                                                        @if(trim($materi->isi))
                                                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $materi->isi }}</p>
                                                        @endif
                                                        <p class="text-[11px] text-slate-500 mt-0.5">Pertemuan {{ $materi->pertemuan }} · Tipe: {{ ucfirst($materi->tipe) }}</p>
                                                    </div>
                                                    <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                        <div class="flex items-center gap-2">
                                                            <button @click="editing = true" class="text-xs font-medium text-sky-600 hover:text-sky-700">Edit</button>
                                                            <form method="POST" action="{{ route('mentor.kelas.materi.destroy', [$kelas, $materi]) }}" onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Tampilan Embedded File di bawah card -->
                                                @if ($materi->file)
                                                    @php
                                                        $fileUrl = asset('storage/' . $materi->file);
                                                        $extension = strtolower(pathinfo($materi->file, PATHINFO_EXTENSION));
                                                    @endphp
                                                    <div class="ml-14 mt-2 overflow-hidden rounded-md border border-slate-200 bg-slate-100 shadow-sm relative">
                                                        @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                            <!-- Menampilkan jika berupa Gambar -->
                                                            <img src="{{ $fileUrl }}" alt="{{ $materi->judul }}" class="w-full h-auto max-h-96 object-contain">
                                                        @elseif(in_array($extension, ['mp4', 'webm', 'ogg']))
                                                            <!-- Menampilkan jika berupa Video -->
                                                            <video controls class="w-full h-auto max-h-96 bg-black">
                                                                <source src="{{ $fileUrl }}" type="video/{{ $extension == 'mp4' ? 'mp4' : ($extension == 'webm' ? 'webm' : 'ogg') }}">
                                                                Browser Anda tidak mendukung video HTML5.
                                                            </video>
                                                        @elseif($extension == 'pdf')
                                                            <!-- Menampilkan PDF Iframe Viewer -->
                                                            <iframe src="{{ $fileUrl }}" class="w-full h-96 border-0" title="{{ $materi->judul }}"></iframe>
                                                        @else
                                                            <!-- Fallback: Untuk Dokumen lain dsb -->
                                                            <div class="flex flex-col items-center justify-center p-8 text-slate-500 gap-3">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12 text-indigo-300">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                                </svg>
                                                                <p class="text-sm font-medium">Format file ini membutuhkan aplikasi eksternal</p>
                                                                <a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center justify-center rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                                                    Unduh {{ strtoupper($extension) }}
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="ml-14 mt-2 text-left">
                                                        <a href="{{ $fileUrl }}" target="_blank" download class="text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                                            Unduh file
                                                        </a>
                                                    </div>
                                                @endif

                                                <!-- Edit Mode -->
                                                <div x-show="editing" style="display: none;" class="bg-slate-50 p-6 rounded-md border border-slate-200 max-w-4xl mx-auto mt-4 text-left shadow-sm">
                                                    <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Materi Pembelajaran</h4>
                                                    <form method="POST" action="{{ route('mentor.kelas.materi.update', [$kelas, $materi]) }}" enctype="multipart/form-data" class="grid gap-4">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="grid sm:grid-cols-2 gap-4">
                                                            <div>
                                                                <label class="block text-xs font-medium text-slate-700 mb-1">Judul Materi</label>
                                                                <input type="text" name="judul" value="{{ $materi->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-medium text-slate-700 mb-1">Pertemuan Ke-</label>
                                                                <input type="number" name="pertemuan" min="1" value="{{ $materi->pertemuan }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            </div>
                                                        </div>
                                                        
                                                        <div>
                                                            <label class="block text-xs font-medium text-slate-700 mb-1">Isi Materi</label>
                                                            <textarea name="isi" rows="4" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $materi->isi }}</textarea>
                                                        </div>

                                                        <div class="grid sm:grid-cols-2 gap-4">
                                                            <div>
                                                                <label class="block text-xs font-medium text-slate-700 mb-1">Tipe</label>
                                                                <select name="tipe" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                                    <option value="artikel" {{ $materi->tipe === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                                                    <option value="link" {{ $materi->tipe === 'link' ? 'selected' : '' }}>Link</option>
                                                                    <option value="video" {{ $materi->tipe === 'video' ? 'selected' : '' }}>Video</option>
                                                                    <option value="pdf" {{ $materi->tipe === 'pdf' ? 'selected' : '' }}>PDF</option>
                                                                    <option value="ppt" {{ $materi->tipe === 'ppt' ? 'selected' : '' }}>PPT</option>
                                                                </select>
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-medium text-slate-700 mb-1">Ganti File (Opsional)</label>
                                                                <input type="file" name="file" class="w-full rounded border border-slate-300 px-3 py-2 text-sm bg-white" accept=".pdf,.ppt,.pptx,.mp4,.mov,.avi,.wmv,.mkv">
                                                                <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti file lama.</p>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-medium text-slate-700 mb-1">URL YouTube / Link</label>
                                                            <input type="url" name="url" value="{{ $materi->url }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="https://www.youtube.com/watch?v=...">
                                                        </div>

                                                        <div class="flex justify-end gap-3 pt-4 border-t mt-2">
                                                            <button type="button" @click="editing = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 rounded hover:bg-slate-200 transition">Batal</button>
                                                            <button type="submit" class="rounded bg-sky-600 px-6 py-2 text-sm font-semibold text-white hover:bg-sky-700 transition shadow-sm">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Post Test -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Post Test</h2>
                                    </div>
                                </summary>
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                                    @if ($posttests->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada Post Test.</div>
                                    @else
                                        @foreach ($posttests as $quiz)
                                            <div x-data="{ editing: false }" class="rounded-md p-2 transition hover:bg-slate-50">
                                                <div x-show="!editing" class="flex items-start gap-4">
                                                    <div class="bg-violet-100 text-violet-600 p-2.5 rounded shadow-sm shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
                                                            <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z"/>
                                                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1"/>
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 py-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $quiz->judul }}</h3>
                                                        </div>
                                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-400">Post Test</span>
                                                        @if ($quiz->deskripsi)
                                                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                                        @endif
                                                        <p class="text-[11px] text-slate-500 mt-0.5">Durasi: {{ $quiz->waktu_pengerjaan }} menit · Nilai maks: {{ $quiz->nilai_maksimal }} · Status: {{ ucfirst($quiz->status) }}</p>
                                                    </div>
                                                    <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                        <button @click="editing = true" class="text-xs font-medium text-sky-600 hover:text-sky-700">Edit</button>
                                                        <form method="POST" action="{{ route('mentor.kelas.quiz.destroy', [$kelas, $quiz]) }}" onsubmit="return confirm('Yakin ingin menghapus quiz ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div x-show="editing" style="display: none;" class="mt-3 rounded-md border border-slate-200 bg-slate-50 p-4">
                                                    <form method="POST" action="{{ route('mentor.kelas.quiz.update', [$kelas, $quiz]) }}" class="grid gap-3">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="text" name="judul" value="{{ $quiz->judul }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $quiz->deskripsi }}</textarea>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <select name="tipe" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                                <option value="pretest" {{ $quiz->tipe === 'pretest' ? 'selected' : '' }}>Pretest</option>
                                                                <option value="posttest" {{ $quiz->tipe === 'posttest' ? 'selected' : '' }}>Post Test</option>
                                                            </select>
                                                            <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                                <option value="draft" {{ $quiz->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                                <option value="aktif" {{ $quiz->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="selesai" {{ $quiz->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                        </div>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <input type="number" name="waktu_pengerjaan" min="5" max="300" value="{{ $quiz->waktu_pengerjaan }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <input type="number" name="nilai_maksimal" min="1" max="1000" value="{{ $quiz->nilai_maksimal }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        </div>
                                                        <div class="grid gap-3 sm:grid-cols-2">
                                                            <input type="datetime-local" name="mulai" value="{{ $quiz->mulai?->format('Y-m-d\\TH:i') }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                                            <input type="datetime-local" name="selesai" value="{{ $quiz->selesai?->format('Y-m-d\\TH:i') }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                                        </div>
                                                        <div class="flex justify-end gap-2 pt-2">
                                                            <button type="button" @click="editing = false" class="rounded bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">Batal</button>
                                                            <button type="submit" class="rounded bg-sky-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Diskusi -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Diskusi</h2>
                                    </div>
                                </summary>
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                                    @if ($diskusiKelas->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada diskusi general.</div>
                                    @else
                                        @foreach ($diskusiKelas as $diskusi)
                                            <div x-data="{ editing: false }" class="p-2 transition hover:bg-slate-50 rounded-md">
                                                <!-- View Mode -->
                                                <div x-show="!editing" class="flex items-start gap-4">
                                                    <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 py-1">
                                                        <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ str_replace('Diskusi: ', '', $diskusi->judul) }}</h3>
                                                        <p class="text-sm font-semibold text-slate-600 mt-1">Deskripsi: <span class="font-normal">{{ $diskusi->deskripsi ?? $diskusi->isi }}</span></p>
                                                        <p class="text-[11px] text-slate-500 mt-0.5">Dibuat: {{ $diskusi->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
                                                    </div>
                                                    <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                        <button @click="editing = true" class="text-xs text-sky-600 hover:text-sky-700 font-medium">Edit</button>
                                                        <form method="POST" action="{{ route('mentor.kelas.materi.destroy', [$kelas, $diskusi]) }}" onsubmit="return confirm('Yakin ingin menghapus diskusi ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <!-- Edit Mode -->
                                                <div x-show="editing" style="display: none;" class="bg-slate-100 p-4 rounded-md border border-slate-200 mt-2">
                                                    <form method="POST" action="{{ route('mentor.kelas.materi.update', [$kelas, $diskusi]) }}" class="grid gap-3">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="tipe" value="artikel">
                                                        <input type="text" name="judul" value="{{ $diskusi->judul }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        <textarea name="isi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $diskusi->isi }}</textarea>
                                                        <input type="number" name="pertemuan" value="{{ $diskusi->pertemuan }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                        <div class="flex justify-end gap-2 pt-2">
                                                            <button type="button" @click="editing = false" class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                                                            <button type="submit" class="rounded bg-sky-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Evaluasi -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Evaluasi</h2>
                                    </div>
                                </summary>
                                
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                                    @if ($kelas->tugas->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada Evaluasi.</div>
                                    @else
                                        @foreach ($kelas->tugas as $tugas)
                                            @php $submission = $tugas->submissions->first(); @endphp
                                            <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                                <div class="bg-orange-100 text-orange-600 p-2.5 rounded shadow-sm shrink-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1 py-1">
                                                    <h3 class="text-blue-800 text-base font-semibold leading-tight">
                                                        <a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="hover:underline">{{ $tugas->judul }}</a>
                                                    </h3>
                                                    <p class="text-sm text-slate-600 mt-1 line-clamp-3">{{ $tugas->deskripsi }}</p>
                                                    
                                                    <div class="mt-2.5">
                                                        <p class="text-[11px] font-bold text-slate-700">Due: <span class="font-normal">{{ $tugas->deadline?->format('l, d F Y, h:i A') ?? '-' }}</span></p>
                                                        @if ($submission)
                                                            <p class="text-[11px] font-bold text-emerald-600 mt-1">Submitted: <span class="font-normal">Sudah dikumpulkan.</span></p>
                                                        @else
                                                            <p class="text-[11px] font-bold text-amber-600 mt-1">Status: <span class="font-normal">Belum dikumpulkan.</span></p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                    <a href="#tugas-edit-{{ $tugas->id }}" class="text-xs font-medium text-sky-600 hover:text-sky-700">Edit</a>
                                                    <form method="POST" action="{{ route('mentor.kelas.tugas.destroy', [$kelas, $tugas]) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </details>

                            <!-- Assignment Section -->
                            <details class="group mb-5" open>
                                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                                    <div class="flex items-center gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                        <h2 class="text-xl font-medium tracking-tight">Penugasan</h2>
                                    </div>
                                </summary>
                                
                                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                                    @if ($kelas->tugas->isEmpty())
                                        <div class="text-sm text-slate-500 pl-11">Tidak ada tugas aktif di section ini.</div>
                                        @else
                                            @foreach ($kelas->tugas as $tugas)
                                                @php $submission = $tugas->submissions->first(); @endphp
                                                <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                                    <div class="bg-orange-100 text-orange-600 p-2.5 rounded shadow-sm shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 py-1">
                                                        <h3 class="text-blue-800 text-base font-semibold leading-tight">
                                                            <a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="hover:underline">{{ $tugas->judul }}</a>
                                                        </h3>
                                                        <p class="text-sm text-slate-600 mt-1 line-clamp-3">{{ $tugas->deskripsi }}</p>
                                                        
                                                        <div class="mt-2.5">
                                                            <p class="text-[11px] font-bold text-slate-700">Due: <span class="font-normal">{{ $tugas->deadline?->format('l, d F Y, h:i A') ?? '-' }}</span></p>
                                                            @if ($submission)
                                                                <p class="text-[11px] font-bold text-emerald-600 mt-1">Submitted: <span class="font-normal">Sudah dikumpulkan.</span></p>
                                                            @else
                                                                <p class="text-[11px] font-bold text-amber-600 mt-1">Status: <span class="font-normal">Belum dikumpulkan.</span></p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                    @endif
                                </div>
                                <hr class="border-slate-200 my-5">
                            </details>            
                        </div>
                    </div>

                    <!-- Tugas Section -->
                    <details class="group mb-5" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                            <div class="flex items-center gap-4">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                                <h2 class="text-xl font-medium tracking-tight">Tugas &amp; Evaluasi</h2>
                            </div>
                        </summary>
                        
                        <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                            @if ($kelas->tugas->isEmpty())
                                <div class="text-sm text-slate-500 pl-11">Tidak ada modul tugas yang diberikan.</div>
                            @else
                                @foreach ($kelas->tugas as $tugas)
                                    <div x-data="{ editing: false }" id="tugas-edit-{{ $tugas->id }}" class="transition border border-pink-200 bg-pink-50/30 rounded-md">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex flex-col sm:flex-row items-start gap-4 p-4">
                                            <div class="bg-pink-100 text-pink-600 p-2.5 rounded shadow-sm shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 w-full">
                                                <div class="flex items-start justify-between">
                                                    <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $tugas->judul }}</h3>
                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <button @click="editing = true" class="text-xs text-sky-600 hover:text-sky-700 font-medium px-2 border-r border-pink-200">Edit</button>
                                                        <form method="POST" action="{{ route('mentor.kelas.tugas.destroy', [$kelas, $tugas]) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium px-1">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                                
                                                <p class="text-sm text-slate-700 mt-2">{{ $tugas->deskripsi }}</p>
                                                
                                                <div class="mt-3 flex items-center justify-between flex-wrap gap-2 text-xs font-medium border-t border-pink-200 pt-3">
                                                    <span class="text-rose-600">Tenggat Waktu: {{ \Illuminate\Support\Carbon::parse($tugas->deadline)->format('l, d F Y, H:i') }}</span>
                                                    <span class="text-slate-600">Terbuka: {{ $tugas->created_at?->format('l, d F Y, H:i') }}</span>
                                                </div>

                                                <div class="mt-3">
                                                    <a href="{{ route('mentor.kelas.tugas.show', [$kelas, $tugas]) }}" class="inline-flex items-center rounded bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Nilai Pengumpulan</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="p-6 bg-white rounded-b-md border-t border-pink-200 shadow-inner">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Tugas</h4>
                                            <form method="POST" action="{{ route('mentor.kelas.tugas.update', [$kelas, $tugas]) }}" class="grid gap-4">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Judul Tugas</label>
                                                        <input type="text" name="judul" value="{{ $tugas->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                                                        <select name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <option value="draft" {{ $tugas->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                            <option value="aktif" {{ $tugas->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                            <option value="selesai" {{ $tugas->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Tugas</label>
                                                    <textarea name="deskripsi" rows="3" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $tugas->deskripsi }}</textarea>
                                                </div>

                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Tenggat Waktu / Deadline</label>
                                                        <input type="datetime-local" name="deadline" value="{{ date('Y-m-d\TH:i', strtotime($tugas->deadline)) }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Nilai Maksimal</label>
                                                        <input type="number" name="nilai_maksimal" min="1" max="100" value="{{ $tugas->nilai_maksimal }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                </div>

                                                <div class="flex justify-end gap-3 mt-4 pt-4 border-t">
                                                    <button type="button" @click="editing = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 rounded hover:bg-slate-200 transition">Batal</button>
                                                    <button type="submit" class="rounded bg-sky-600 px-6 py-2 text-sm font-semibold text-white hover:bg-sky-700 transition shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </details>
                </div>

                <!-- TAB KELOLA / UPLOAD -->
                <div x-show="tab === 'kelola'" style="display: none;">
                    <div class="grid gap-6 lg:grid-cols-2">
                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Materi</h4>
                            <form method="POST" action="{{ route('mentor.kelas.materi.store', $kelas) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul materi" required>
                                <textarea name="isi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Isi materi"></textarea>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="number" name="pertemuan" min="1" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertemuan" required>
                                    <select name="tipe" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="artikel">Artikel</option>
                                        <option value="link">Link</option>
                                        <option value="video">Video</option>
                                        <option value="pdf">PDF</option>
                                        <option value="ppt">PPT</option>
                                    </select>
                                    <input type="url" name="url" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="URL (opsional)">
                                </div>
                                <input type="file" name="file" class="rounded border border-slate-300 px-3 py-2 text-sm bg-white" accept=".pdf,.ppt,.pptx,.mp4,.mov,.avi,.wmv,.mkv">
                                <p class="text-xs text-slate-500">Upload file untuk materi PDF, PPT, atau video.</p>
                                <button type="submit" class="w-full sm:w-auto rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Materi</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Tugas</h4>
                            <form method="POST" action="{{ route('mentor.kelas.tugas.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul tugas" required>
                                <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Deskripsi tugas"></textarea>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="datetime-local" name="deadline" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                    <input type="number" name="nilai_maksimal" min="1" max="1000" value="100" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="draft">Draft</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full sm:w-auto rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Tugas</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Diskusi</h4>
                            <form method="POST" action="{{ route('mentor.kelas.diskusi.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="topik" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Topik diskusi" required>
                                <textarea name="isi" rows="4" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertanyaan pemantik diskusi" required></textarea>
                                <input type="number" name="pertemuan" min="1" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertemuan" required>
                                <button type="submit" class="w-full sm:w-auto rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Publikasikan Diskusi</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Quiz</h4>
                            <form method="POST" action="{{ route('mentor.kelas.quiz.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul quiz" required>
                                <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Deskripsi quiz"></textarea>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-700">Tipe Quiz</label>
                                    <select name="tipe" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="pretest">Pretest</option>
                                        <option value="posttest">Post Test</option>
                                    </select>
                                </div>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <input type="number" name="waktu_pengerjaan" min="5" max="300" value="60" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Durasi (menit)" required>
                                    <input type="number" name="nilai_maksimal" min="1" max="1000" value="100" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                </div>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="datetime-local" name="mulai" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                    <input type="datetime-local" name="selesai" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="draft">Draft</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full sm:w-auto rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Quiz</button>
                            </form>
                        </article>
                    </div>
                </div>

                <!-- TAB PESERTA -->
                <div x-show="tab === 'peserta'" style="display: none;">
                    <section class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-bold text-slate-900">Peserta Kelas ({{ $kelas->enrollments->count() }})</h3>
                        <p class="text-sm text-slate-600 mt-1">Daftar peserta yang terdaftar pada kelas ini beserta statusnya.</p>
                        
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @forelse ($kelas->enrollments as $enrollment)
                                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-700 font-bold uppercase shrink-0">
                                            {{ substr($enrollment->peserta?->name ?? '?', 0, 2) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 truncate">{{ $enrollment->peserta?->name ?? 'Peserta Terhapus' }}</p>
                                            <p class="text-xs text-slate-500 truncate">{{ $enrollment->peserta?->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex justify-between items-center text-xs">
                                        <span class="text-slate-500">Status:</span>
                                        <span class="font-semibold px-2 py-1 rounded {{ $enrollment->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-8 text-center text-slate-500 border border-dashed border-slate-300 rounded-lg">
                                    Belum ada peserta yang mendaftar ke kelas ini.
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>