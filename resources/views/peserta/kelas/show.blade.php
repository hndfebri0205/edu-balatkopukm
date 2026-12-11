<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Detail Kelas') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10" x-data="{ refreshTimer: null }" x-init="refreshTimer = setInterval(() => { const activeTag = document.activeElement?.tagName; const isEditing = activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT'; const hasFiles = Array.from(document.querySelectorAll('input[type=file]')).some(el => el.files && el.files.length > 0); const hasQuizFormOpen = Boolean(document.querySelector('[data-quiz-editing=&quot;true&quot;]')); if (!isEditing && !hasFiles && !hasQuizFormOpen) window.location.reload(); }, 30000)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Header Profiling Banner Playful Claymorphic Blue -->
            <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

                <div class="relative space-y-3">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-sky-100">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 rounded-full border border-slate-900 bg-white/20 px-3 py-0.5 text-white hover:bg-white/30">
                            <flux:icon name="home" class="size-3.5" />
                            <span>Dashboard</span>
                        </a>
                        <span>›</span>
                        <a href="{{ route('peserta.kelas.index') }}" class="inline-flex items-center rounded-full border border-slate-900 bg-white/20 px-3 py-0.5 text-white hover:bg-white/30">
                            Kelas Saya
                        </a>
                        <span>›</span>
                        <span class="rounded-full border border-slate-900 bg-sky-300 px-3 py-0.5 font-black text-slate-950">
                            {{ \Illuminate\Support\Str::limit($kelas->nama, 25) }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-white">
                        {{ $kelas->nama }}
                    </h1>
                    @if($kelas->program)
                        <p class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            Program: {{ $kelas->program->nama }}
                        </p>
                    @endif
                </div>
            </div>

            @if (session('status') || session('success'))
                <div role="status" class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    {{ session('status') ?? session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div role="alert" class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] space-y-1">
                    @if (session('error'))
                        <p>{{ session('error') }}</p>
                    @endif
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (($flowState['requirements']['pretest'] ?? true) && ! ($flowState['pretest_open'] ?? true))
                <div class="rounded-2xl border-2 border-slate-900 bg-amber-200 p-4 font-bold text-amber-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    <p class="font-black">⚠️ Tahap Pretest Terkunci</p>
                    <p class="mt-1 text-xs">Silakan selesaikan presensi terlebih dahulu untuk membuka lembar pretest.</p>
                </div>
            @endif

            @php
                $pretests = $kelas->quizzes->where('tipe', 'pretest')->values();
                $posttests = $kelas->quizzes->where('tipe', 'posttest')->values();
                $progressPct = $progressSummary['percentage'] ?? 0;
                $completedStagesCount = $progressSummary['completed_stages'] ?? 0;
                $totalStagesCount = $progressSummary['total_stages'] ?? 0;
                $stageCards = [
                    [
                        'label' => 'Presensi',
                        'value' => ! ($flowState['requirements']['attendance'] ?? true)
                            ? 'Dilewati'
                            : (($progressSummary['attendance_done'] ?? false)
                                ? 'Selesai'
                                : ($attendanceSessions->isEmpty() ? 'Tidak Ada' : 'Belum')),
                        'badge' => ! ($flowState['requirements']['attendance'] ?? true)
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['attendance_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : 'bg-slate-200 text-slate-800'),
                    ],
                    [
                        'label' => 'Pretest',
                        'value' => ! ($flowState['requirements']['pretest'] ?? true)
                            ? 'Dilewati'
                            : ($pretests->isEmpty() && ! ($progressSummary['pretest_done'] ?? false)
                                ? 'Tidak Ada'
                                : (($progressSummary['pretest_done'] ?? false)
                                    ? 'Selesai'
                                    : ($flowState['pretest_open'] ? 'Terbuka' : 'Terkunci'))),
                        'badge' => ! ($flowState['requirements']['pretest'] ?? true) || ($pretests->isEmpty() && ! ($progressSummary['pretest_done'] ?? false))
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['pretest_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : ($flowState['pretest_open'] ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-700')),
                    ],
                    [
                        'label' => 'Materi',
                        'value' => ! ($flowState['requirements']['materials'] ?? true)
                            ? 'Dilewati'
                            : ($materiPembelajaran->isEmpty() && ! ($progressSummary['material_done'] ?? false)
                                ? 'Tidak Ada'
                                : (($progressSummary['material_done'] ?? false)
                                    ? 'Selesai'
                                    : ($flowState['material_open'] ? 'Terbuka' : 'Terkunci'))),
                        'badge' => ! ($flowState['requirements']['materials'] ?? true) || ($materiPembelajaran->isEmpty() && ! ($progressSummary['material_done'] ?? false))
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['material_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : ($flowState['material_open'] ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')),
                    ],
                    [
                        'label' => 'Diskusi',
                        'value' => ! ($flowState['requirements']['discussion'] ?? true)
                            ? 'Dilewati'
                            : ($diskusiKelas->isEmpty() && ! ($progressSummary['discussion_done'] ?? false)
                                ? 'Tidak Ada'
                                : (($progressSummary['discussion_done'] ?? false)
                                    ? 'Selesai'
                                    : ($flowState['discussion_open'] ? 'Terbuka' : 'Terkunci'))),
                        'badge' => ! ($flowState['requirements']['discussion'] ?? true) || ($diskusiKelas->isEmpty() && ! ($progressSummary['discussion_done'] ?? false))
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['discussion_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : ($flowState['discussion_open'] ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')),
                    ],
                    [
                        'label' => 'Post Test',
                        'value' => ! ($flowState['requirements']['posttest'] ?? true)
                            ? 'Dilewati'
                            : ($posttests->isEmpty() && ! ($progressSummary['posttest_done'] ?? false)
                                ? 'Tidak Ada'
                                : (($progressSummary['posttest_done'] ?? false)
                                    ? 'Selesai'
                                    : ($flowState['posttest_open'] ? 'Terbuka' : 'Terkunci'))),
                        'badge' => ! ($flowState['requirements']['posttest'] ?? true) || ($posttests->isEmpty() && ! ($progressSummary['posttest_done'] ?? false))
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['posttest_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : ($flowState['posttest_open'] ? 'bg-purple-300 text-slate-950' : 'bg-slate-200 text-slate-700')),
                    ],
                    [
                        'label' => 'Evaluasi',
                        'value' => ($flowState['requirements']['evaluation'] ?? true)
                            ? (($progressSummary['evaluation_done'] ?? false) ? 'Terkirim' : ($flowState['evaluation_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'badge' => ($flowState['requirements']['evaluation'] ?? true)
                            ? (($progressSummary['evaluation_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : ($flowState['evaluation_open'] ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-700'))
                            : 'bg-slate-200 text-slate-700',
                    ],
                    [
                        'label' => 'Tugas',
                        'value' => $kelas->tugas->isEmpty() && ! ($progressSummary['assignment_done'] ?? false)
                            ? 'Tidak Ada'
                            : (($progressSummary['assignment_done'] ?? false)
                                ? 'Selesai'
                                : ($flowState['assignment_open'] ? 'Terbuka' : 'Terkunci')),
                        'badge' => $kelas->tugas->isEmpty() && ! ($progressSummary['assignment_done'] ?? false)
                            ? 'bg-slate-200 text-slate-700'
                            : (($progressSummary['assignment_done'] ?? false)
                                ? 'bg-emerald-300 text-slate-950'
                                : ($flowState['assignment_open'] ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')),
                    ],
                ];
            @endphp

            <!-- Overall Class Progress Bar -->
            <div class="rounded-2xl border-2 border-slate-900 bg-white p-4 sm:p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-black text-slate-900 mb-2">
                    <span>Progres Pembelajaran Kelas</span>
                    <span class="{{ $progressPct >= 100 ? 'text-emerald-700' : 'text-blue-700' }}">
                        {{ $progressPct }}% Selesai
                        @if ($totalStagesCount > 0)
                            <span class="text-slate-500 font-bold">({{ $completedStagesCount }}/{{ $totalStagesCount }} tahap aktif)</span>
                        @endif
                    </span>
                </div>
                <div
                    class="h-4 w-full rounded-full border-2 border-slate-900 bg-slate-100 p-0.5 overflow-hidden"
                    role="progressbar"
                    aria-valuenow="{{ $progressPct }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Progres pembelajaran kelas {{ $kelas->nama }}"
                >
                    <div class="h-full rounded-full {{ $progressPct >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }} transition-all duration-500" style="width: {{ $progressPct }}%"></div>
                </div>
            </div>

            <!-- Stage Progress Indicator Claymorphic -->
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                @foreach ($stageCards as $stage)
                    <div class="rounded-2xl border-2 border-slate-900 bg-white p-3 text-center shadow-[2px_2px_0px_0px_#0f172a]">
                        <span class="block text-[11px] font-black uppercase text-slate-500">{{ $stage['label'] }}</span>
                        <span class="mt-1.5 inline-block rounded-full border border-slate-900 {{ $stage['badge'] }} px-2 py-0.2 text-[10px] font-black uppercase shadow-[1px_1px_0px_0px_#0f172a]">
                            {{ $stage['value'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="space-y-5">
                <!-- 1. Presensi -->
                <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="check-circle" class="size-4 text-slate-950" />
                            </span>
                            <span class="text-base sm:text-lg">Presensi Kelas</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['attendance'] ?? true) ? 'bg-slate-200 text-slate-700' : (($progressSummary['attendance_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : ($attendanceSessions->isEmpty() ? 'bg-slate-200 text-slate-700' : 'bg-amber-300 text-slate-950')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['attendance'] ?? true) ? 'Dilewati' : (($progressSummary['attendance_done'] ?? false) ? 'Selesai' : ($attendanceSessions->isEmpty() ? 'Tidak Ada' : 'Belum Selesai')) }}
                        </span>
                    </summary>
                    
                    <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                        @if ($attendanceSessions->isEmpty())
                            <div class="text-xs font-bold text-slate-500">Belum ada sesi presensi untuk kelas ini.</div>
                        @else
                            @foreach ($attendanceSessions as $session)
                                @php
                                    $record = $session->details->first();
                                @endphp
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                                    @php
                                        $isRejected = (bool) ($record && $record->status === 'rejected');
                                        $isSubmitted = (bool) ($record && $record->submitted_at && ! $isRejected);
                                        $canAttend = $session->isOpen() || (bool) ($record?->is_unlocked);
                                    @endphp
                                    <div>
                                        <h3 class="text-sm font-black text-slate-900">Pertemuan {{ $session->pertemuan }} &middot; Daftar Hadir</h3>
                                        <p class="mt-1 text-xs font-bold text-slate-700">
                                            Status:
                                            @if ($isRejected)
                                                <span class="text-rose-800 font-black">Presensi ditolak oleh admin atau mentor</span>
                                            @elseif ($isSubmitted)
                                                <span class="text-emerald-800 font-black">Sudah Hadir (Tercatat {{ $record->submitted_at->format('d M Y, H:i') }})</span>
                                            @elseif ($canAttend)
                                                <span class="text-amber-800 font-black">Belum melakukan presensi pada sesi ini</span>
                                            @else
                                                <span class="text-rose-800 font-black">Jendela presensi ditutup. Hubungi admin atau mentor jika membutuhkan akses susulan.</span>
                                            @endif
                                        </p>
                                        <p class="mt-0.5 text-[11px] font-bold text-slate-600">
                                            Jadwal: {{ $session->mulai?->format('d M Y, H:i') ?? '-' }}
                                            @if ($session->selesai)
                                                s/d {{ $session->selesai->format('d M Y, H:i') }}
                                            @endif
                                            @if ($session->deadline)
                                                &bull; Batas {{ substr($session->deadline, 0, 5) }}
                                            @endif
                                        </p>
                                    </div>

                                    @if ($isRejected)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                            <flux:icon name="x-circle" class="size-3.5" aria-hidden="true" />
                                            <span>Presensi Ditolak</span>
                                        </span>
                                    @elseif ($isSubmitted)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                            <flux:icon name="check" class="size-3.5" />
                                            <span>Sudah Presensi</span>
                                        </span>
                                    @elseif ($canAttend)
                                        <form method="POST" action="{{ route('peserta.absensi.store') }}">
                                            @csrf
                                            <input type="hidden" name="absensi_id" value="{{ $session->id }}">
                                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-4 py-2 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all shrink-0">
                                                <flux:icon name="check" class="size-3.5" />
                                                <span>Saya Hadir</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                            <flux:icon name="lock-closed" class="size-3.5" />
                                            <span>Presensi Ditutup</span>
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </details>

                <!-- 2. Pretest -->
                <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between bg-amber-50/70 p-5 font-black text-slate-900 transition hover:bg-amber-100">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="pencil" class="size-4 text-slate-950" aria-hidden="true" />
                            </span>
                            <span class="text-base sm:text-lg">Pretest</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['pretest'] ?? true) || ($pretests->isEmpty() && ! ($progressSummary['pretest_done'] ?? false)) ? 'bg-slate-200 text-slate-700' : (($progressSummary['pretest_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['pretest_open'] ?? false) ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['pretest'] ?? true) ? 'Dilewati' : ($pretests->isEmpty() && ! ($progressSummary['pretest_done'] ?? false) ? 'Tidak Ada' : (($progressSummary['pretest_done'] ?? false) ? 'Selesai' : (($flowState['pretest_open'] ?? false) ? 'Terbuka' : 'Terkunci'))) }}
                        </span>
                    </summary>
                    <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                        @if (($flowState['requirements']['pretest'] ?? true) && ! ($flowState['pretest_open'] ?? false))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Pretest akan terbuka setelah tahap presensi diselesaikan.
                            </div>
                        @elseif (! ($flowState['requirements']['pretest'] ?? true))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Pretest tidak diwajibkan pada kurikulum kelas ini.
                            </div>
                        @else
                            @if ($pretests->isEmpty())
                                <div class="text-xs font-bold text-slate-500">Tidak ada kuis Pretest untuk kelas ini.</div>
                            @else
                                @foreach ($pretests as $quiz)
                                    <x-peserta-quiz-stage-card
                                        :kelas="$kelas"
                                        :quiz="$quiz"
                                    />
                                @endforeach
                            @endif
                        @endif
                    </div>
                </details>

                <!-- 3. Pembelajaran Mandiri / Materi -->
                <details class="group rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between bg-sky-50/70 p-5 font-black text-slate-900 transition hover:bg-sky-100">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                <flux:icon name="book-open" class="size-4 text-slate-950" />
                            </span>
                            <span class="text-base sm:text-lg">Materi Pembelajaran Mandiri</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['materials'] ?? true) || ($materiPembelajaran->isEmpty() && ! ($progressSummary['material_done'] ?? false)) ? 'bg-slate-200 text-slate-700' : (($progressSummary['material_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['material_open'] ?? false) ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['materials'] ?? true) ? 'Dilewati' : ($materiPembelajaran->isEmpty() && ! ($progressSummary['material_done'] ?? false) ? 'Tidak Ada' : (($progressSummary['material_done'] ?? false) ? 'Selesai' : (($flowState['material_open'] ?? false) ? 'Terbuka' : 'Terkunci'))) }}
                        </span>
                    </summary>

                    <div class="border-t-2 border-slate-900">
                        @if (($flowState['requirements']['materials'] ?? true) && ! ($flowState['material_open'] ?? false))
                            <div class="p-5 sm:p-6">
                                <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4 text-xs font-bold text-slate-700">
                                    Materi akan terbuka otomatis setelah pretest selesai dikerjakan.
                                </div>
                            </div>
                        @elseif (! ($flowState['requirements']['materials'] ?? true))
                            <div class="p-5 sm:p-6">
                                <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4 text-xs font-bold text-slate-700">
                                    Materi pembelajaran tidak diwajibkan pada alur kelas ini.
                                </div>
                            </div>
                        @elseif ($materiPembelajaran->isEmpty())
                            <div class="p-5 sm:p-6 text-xs font-bold text-slate-500">Belum ada materi pembelajaran yang diunggah.</div>
                        @else
                            <div class="divide-y divide-slate-200">
                                @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                                    @php
                                        $canAccess = $flowState['material_open'] ?? false;
                                        $isAccessed = $materi->accessLogs->contains(fn ($log) => $log->viewed_at !== null || $log->downloaded_at !== null);
                                    @endphp

                                    @if ($canAccess)
                                        <div class="p-5 sm:p-6 space-y-3 bg-white">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                                <div class="min-w-0 space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                                                            Pertemuan {{ $materi->pertemuan }} · {{ strtoupper($materi->tipe) }}
                                                        </span>
                                                        @if ($isAccessed)
                                                            <span class="rounded-full border border-emerald-700 bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-900">
                                                                ✓ Sudah dipelajari
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <h3 class="text-base font-black text-slate-900 leading-snug">{{ $materi->judul }}</h3>
                                                    @if (trim((string) $materi->isi) !== '')
                                                        <div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700">
                                                            {!! $materi->formattedIsiHtml() !!}
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                    <a href="{{ route('peserta.kelas.materi.view', [$kelas, $materi]) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3.5 py-2 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                        <flux:icon name="eye" class="size-3.5" aria-hidden="true" />
                                                        <span>Buka Materi</span>
                                                    </a>
                                                </div>
                                            </div>

                                            <x-media-preview
                                                :item="$materi"
                                                :collapsible="true"
                                                :open="true"
                                                :download-url="$materi->file ? route('peserta.kelas.materi.download', [$kelas, $materi]) : null"
                                            />
                                        </div>
                                    @else
                                        <div class="p-5 sm:p-6 bg-slate-50/80 opacity-70">
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-sm font-black text-slate-700">{{ $materi->judul }}</span>
                                                <span class="rounded-full border border-slate-400 bg-slate-200 px-2.5 py-0.5 text-[10px] font-black text-slate-700">Terkunci</span>
                                            </div>
                                        </div>
                                    @endif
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
                            <span class="text-base sm:text-lg">Forum Diskusi</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['discussion'] ?? true) || ($diskusiKelas->isEmpty() && ! ($progressSummary['discussion_done'] ?? false)) ? 'bg-slate-200 text-slate-700' : (($progressSummary['discussion_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['discussion_open'] ?? false) ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['discussion'] ?? true) ? 'Dilewati' : ($diskusiKelas->isEmpty() && ! ($progressSummary['discussion_done'] ?? false) ? 'Tidak Ada' : (($progressSummary['discussion_done'] ?? false) ? 'Selesai' : (($flowState['discussion_open'] ?? false) ? 'Terbuka' : 'Terkunci'))) }}
                        </span>
                    </summary>
                    <div class="border-t-2 border-slate-900">
                        @if (($flowState['requirements']['discussion'] ?? true) && ! ($flowState['discussion_open'] ?? false))
                            <div class="p-5 sm:p-6">
                                <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4 text-xs font-bold text-slate-700">
                                    Forum diskusi akan terbuka setelah materi selesai dipelajari.
                                </div>
                            </div>
                        @elseif (! ($flowState['requirements']['discussion'] ?? true))
                            <div class="p-5 sm:p-6">
                                <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4 text-xs font-bold text-slate-700">
                                    Diskusi tidak diwajibkan pada alur kelas ini.
                                </div>
                            </div>
                        @elseif ($diskusiKelas->isEmpty())
                            <div class="p-5 sm:p-6 text-center text-xs sm:text-sm font-bold text-slate-500">
                                Belum ada topik diskusi yang dibuka oleh mentor.
                            </div>
                        @else
                            <div class="divide-y divide-slate-200">
                                @foreach ($diskusiKelas as $diskusi)
                                    <x-diskusi-thread
                                        :kelas="$kelas"
                                        :diskusi="$diskusi"
                                        :can-manage="false"
                                        :download-url="$diskusi->file ? route('peserta.kelas.materi.download', [$kelas, $diskusi]) : null"
                                        :mark-read-url="route('peserta.kelas.materi.view', [$kelas, $diskusi])"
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
                                <flux:icon name="document-check" class="size-4 text-slate-950" aria-hidden="true" />
                            </span>
                            <span class="text-base sm:text-lg">Post Test</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['posttest'] ?? true) || ($posttests->isEmpty() && ! ($progressSummary['posttest_done'] ?? false)) ? 'bg-slate-200 text-slate-700' : (($progressSummary['posttest_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['posttest_open'] ?? false) ? 'bg-purple-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['posttest'] ?? true) ? 'Dilewati' : ($posttests->isEmpty() && ! ($progressSummary['posttest_done'] ?? false) ? 'Tidak Ada' : (($progressSummary['posttest_done'] ?? false) ? 'Selesai' : (($flowState['posttest_open'] ?? false) ? 'Terbuka' : 'Terkunci'))) }}
                        </span>
                    </summary>
                    <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                        @if (($flowState['requirements']['posttest'] ?? true) && ! ($flowState['posttest_open'] ?? false))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Post Test akan terbuka setelah tahap sebelumnya selesai.
                            </div>
                        @elseif (! ($flowState['requirements']['posttest'] ?? true))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Post Test tidak diwajibkan pada alur kelas ini.
                            </div>
                        @else
                            @if ($posttests->isEmpty())
                                <div class="text-xs font-bold text-slate-500">Tidak ada kuis Post Test untuk kelas ini.</div>
                            @else
                                @foreach ($posttests as $quiz)
                                    <x-peserta-quiz-stage-card
                                        :kelas="$kelas"
                                        :quiz="$quiz"
                                    />
                                @endforeach
                            @endif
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
                            <span class="text-base sm:text-lg">Evaluasi Pelatihan</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ ! ($flowState['requirements']['evaluation'] ?? true) ? 'bg-slate-200 text-slate-700' : (($progressSummary['evaluation_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['evaluation_open'] ?? false) ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ ! ($flowState['requirements']['evaluation'] ?? true) ? 'Dilewati' : (($progressSummary['evaluation_done'] ?? false) ? 'Terkirim' : (($flowState['evaluation_open'] ?? false) ? 'Terbuka' : 'Terkunci')) }}
                        </span>
                    </summary>
                    <div class="border-t-2 border-slate-900 p-5 sm:p-6 space-y-4">
                        @if (($flowState['requirements']['evaluation'] ?? true) && ! ($flowState['evaluation_open'] ?? false))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Form evaluasi akan terbuka setelah post test selesai.
                            </div>
                        @elseif (! ($flowState['requirements']['evaluation'] ?? true))
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-100 p-4 text-xs font-bold text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">
                                Evaluasi tidak diwajibkan pada alur kelas ini.
                            </div>
                        @elseif ($evaluasiKelas->isEmpty())
                            <div class="text-xs font-bold text-slate-500">Tidak ada evaluasi.</div>
                        @else
                            @foreach ($evaluasiKelas as $evaluasi)
                                <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a] space-y-2">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="text-sm font-black text-slate-900">{{ preg_replace('/^Evaluasi:\s*/i', '', $evaluasi->judul) }}</h3>
                                        @if ($evaluasi->url)
                                            <a href="{{ $evaluasi->url }}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-900 bg-white px-2.5 py-1 text-xs font-black text-blue-700 hover:bg-slate-50">
                                                Tautan Google Form
                                            </a>
                                        @endif
                                    </div>
                                    @if ($evaluasi->isi)
                                        <p class="text-xs font-medium text-slate-700 line-clamp-3">{{ $evaluasi->isi }}</p>
                                    @endif
                                </div>
                            @endforeach
                        @endif

                        @if (($flowState['requirements']['evaluation'] ?? true) && ($flowState['evaluation_open'] ?? false))
                            @if (! ($flowState['evaluation_submitted'] ?? false))
                                <form method="POST" action="{{ route('peserta.kelas.evaluasi.submit', $kelas) }}" class="mt-3">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 px-5 py-2.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer">
                                        <flux:icon name="check" class="size-3.5" aria-hidden="true" />
                                        <span>Konfirmasi Selesai Isi Evaluasi</span>
                                    </button>
                                </form>
                            @else
                                <p class="text-xs font-black text-emerald-700">✓ Evaluasi telah terkirim.</p>
                            @endif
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
                            <span class="text-base sm:text-lg">Penugasan Akhir</span>
                        </div>
                        <span class="rounded-full border-2 border-slate-900 {{ $kelas->tugas->isEmpty() && ! ($progressSummary['assignment_done'] ?? false) ? 'bg-slate-200 text-slate-700' : (($progressSummary['assignment_done'] ?? false) ? 'bg-emerald-300 text-slate-950' : (($flowState['assignment_open'] ?? false) ? 'bg-sky-300 text-slate-950' : 'bg-slate-200 text-slate-700')) }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ $kelas->tugas->isEmpty() && ! ($progressSummary['assignment_done'] ?? false) ? 'Tidak Ada' : (($progressSummary['assignment_done'] ?? false) ? 'Selesai' : (($flowState['assignment_open'] ?? false) ? 'Terbuka' : 'Terkunci')) }}
                        </span>
                    </summary>

                    <div class="border-t-2 border-slate-900">
                        @if (! ($flowState['assignment_open'] ?? false))
                            <div class="p-5 sm:p-6">
                                <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4 text-xs font-bold text-slate-700">
                                    Penugasan akan terbuka setelah evaluasi pelatihan dikirimkan.
                                </div>
                            </div>
                        @elseif ($kelas->tugas->isEmpty())
                            <div class="p-5 sm:p-6 text-xs font-bold text-slate-500">Tidak ada penugasan untuk kelas ini.</div>
                        @else
                            <div class="divide-y divide-slate-200">
                                @foreach ($kelas->tugas as $tugas)
                                    @php $submission = $tugas->submissions->first(); @endphp
                                    <div class="p-5 sm:p-6 space-y-3 bg-white">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                            <div class="min-w-0 space-y-1">
                                                <a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="text-base font-black text-blue-700 hover:underline leading-snug">
                                                    {{ $tugas->judul }}
                                                </a>
                                                @if (trim((string) $tugas->deskripsi) !== '')
                                                    <div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700">
                                                        {!! $tugas->formattedDeskripsiHtml() !!}
                                                    </div>
                                                @endif
                                                <div class="pt-0.5 flex flex-wrap items-center gap-3 text-xs font-bold">
                                                    <span class="text-slate-600">Batas: {{ $tugas->deadline?->format('d M Y, H:i') ?? '-' }}</span>
                                                    @if ($submission)
                                                        <span class="text-emerald-800 font-black">✓ Sudah dikumpulkan</span>
                                                    @else
                                                        <span class="text-amber-800 font-black">Belum dikumpulkan</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                                                <span>{{ $submission ? 'Lihat Tugas' : 'Kirim Tugas' }}</span>
                                            </a>
                                        </div>

                                        <x-tugas-media-preview :tugas="$tugas" :collapsible="true" :open="true" />
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>
            </div>
        </div>
    </div>
</x-layouts.app>
