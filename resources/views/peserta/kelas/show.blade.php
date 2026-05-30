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
                <a href="{{ route('dashboard') }}" class="hover:underline flex items-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </a>
                <span class="text-white/60">&rsaquo;</span>
                <a href="{{ route('peserta.kelas.index') }}" class="hover:underline shrink-0">My courses</a>
                <span class="text-white/60">&rsaquo;</span>
                <span class="shrink-0 line-clamp-1">{{ \Illuminate\Support\Str::limit($kelas->nama, 30) }}</span>
            </div>
        </div>
    </div>

    <!-- Tabs Container -->
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl gap-4 px-4 sm:px-6 md:px-8 lg:px-12">
            <a href="#" class="border-b-2 border-sky-600 px-4 py-4 text-sm font-semibold text-sky-700">Course</a>
        </div>
    </div>

    <!-- Main Content Body -->
    <div class="h-auto bg-white py-8 sm:py-10 min-h-screen" x-data="{ refreshTimer: null }" x-init="refreshTimer = setInterval(() => window.location.reload(), 20000)">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (($flowState['requirements']['pretest'] ?? true) && ! ($flowState['pretest_open'] ?? true))
                <div class="rounded border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="font-semibold">Pretest Terkunci</p>
                    <p class="mt-1">Silakan selesaikan tahap sebelumnya terlebih dahulu untuk membuka pretest.</p>
                </div>
            @endif

            @php
                $pretests = $kelas->quizzes->where('tipe', 'pretest')->values();
                $posttests = $kelas->quizzes->where('tipe', 'posttest')->values();
                $stageCards = [
                    [
                        'label' => 'Presensi',
                        'value' => ($flowState['requirements']['attendance'] ?? true)
                            ? ($flowState['attendance_completed'] ? 'Selesai' : 'Belum')
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['attendance'] ?? true)
                            ? ($flowState['attendance_completed'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700')
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Pretest',
                        'value' => ($flowState['requirements']['pretest'] ?? true)
                            ? ($flowState['pretest_completed'] ? 'Selesai' : ($flowState['pretest_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['pretest'] ?? true)
                            ? ($flowState['pretest_completed'] ? 'bg-emerald-100 text-emerald-800' : ($flowState['pretest_open'] ? 'bg-orange-100 text-orange-800' : 'bg-slate-100 text-slate-700'))
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Materi',
                        'value' => ($flowState['requirements']['materials'] ?? true)
                            ? ($flowState['material_completed'] ? 'Selesai' : ($flowState['material_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['materials'] ?? true)
                            ? ($flowState['material_completed'] ? 'bg-emerald-100 text-emerald-800' : ($flowState['material_open'] ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-700'))
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Diskusi',
                        'value' => ($flowState['requirements']['discussion'] ?? true)
                            ? ($flowState['discussion_completed'] ? 'Selesai' : ($flowState['discussion_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['discussion'] ?? true)
                            ? ($flowState['discussion_completed'] ? 'bg-emerald-100 text-emerald-800' : ($flowState['discussion_open'] ? 'bg-cyan-100 text-cyan-800' : 'bg-slate-100 text-slate-700'))
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Post Test',
                        'value' => ($flowState['requirements']['posttest'] ?? true)
                            ? ($flowState['posttest_completed'] ? 'Selesai' : ($flowState['posttest_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['posttest'] ?? true)
                            ? ($flowState['posttest_completed'] ? 'bg-emerald-100 text-emerald-800' : ($flowState['posttest_open'] ? 'bg-violet-100 text-violet-800' : 'bg-slate-100 text-slate-700'))
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Evaluasi',
                        'value' => ($flowState['requirements']['evaluation'] ?? true)
                            ? ($flowState['evaluation_submitted'] ? 'Terkirim' : ($flowState['evaluation_open'] ? 'Terbuka' : 'Terkunci'))
                            : 'Dilewati',
                        'class' => ($flowState['requirements']['evaluation'] ?? true)
                            ? ($flowState['evaluation_submitted'] ? 'bg-emerald-100 text-emerald-800' : ($flowState['evaluation_open'] ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700'))
                            : 'bg-slate-100 text-slate-700',
                    ],
                    [
                        'label' => 'Tugas',
                        'value' => $flowState['assignment_open'] ? 'Terbuka' : 'Terkunci',
                        'class' => $flowState['assignment_open'] ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-100 text-slate-700',
                    ],
                ];
            @endphp
            
            <details class="group mb-5" open>
                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                        <h2 class="text-xl font-medium tracking-tight">Presensi</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $flowState['attendance_completed'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">{{ $flowState['attendance_completed'] ? 'Selesai' : 'Belum selesai' }}</span>
                </summary>
                
                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                    
                    <!-- Area Presensi -->
                    @if ($attendanceSessions->isEmpty())
                        <div class="text-sm text-slate-500 pl-11">Belum ada sesi presensi untuk kelas ini.</div>
                    @else
                        @foreach ($attendanceSessions as $session)
                            @php
                                $record = $session->details->first();
                            @endphp
                            <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                <div class="bg-emerald-100 text-emerald-600 p-2.5 rounded shadow-sm shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between py-1">
                                    <div>
                                        <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">Pertemuan {{ $session->pertemuan }} · Daftar Hadir</h3>
                                        <p class="text-sm font-semibold text-slate-600 mt-1">
                                            Status: <span class="font-normal">{{ $record?->submitted_at ? 'Sudah Presensi' : 'Belum melakukan presensi pada sesi ini.' }}</span>
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5">Waktu sesi: {{ $session->mulai?->format('d M Y H:i') ?? '-' }}</p>
                                    </div>

                                    @if (! $record?->submitted_at)
                                        <div class="mt-2 sm:mt-0">
                                            <form method="POST" action="{{ route('peserta.absensi.store') }}">
                                                @csrf
                                                <input type="hidden" name="absensi_id" value="{{ $session->id }}">
                                                <button type="submit" class="border border-slate-300 bg-white px-4 py-1.5 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 whitespace-nowrap">
                                                    Saya Hadir
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </details> 

            <!-- pretest -->
            <details class="group mb-5" open>
                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                        <h2 class="text-xl font-medium tracking-tight">Pretest</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ ($flowState['pretest_open'] ?? false) ? 'bg-orange-100 text-orange-800' : 'bg-slate-200 text-slate-700' }}">{{ ($flowState['pretest_open'] ?? false) ? 'Terbuka' : 'Terkunci' }}</span>
                </summary>
                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                    @if (($flowState['requirements']['pretest'] ?? true) && ! ($flowState['pretest_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Pretest akan terbuka setelah tahap sebelumnya selesai.</div>
                    @elseif (! ($flowState['requirements']['pretest'] ?? true))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Pretest tidak diwajibkan pada alur kelas ini.</div>
                    @else
                        @if ($pretests->isEmpty())
                            <div class="text-sm text-slate-500 pl-11">Tidak ada Pretest.</div>
                        @else
                            @foreach ($pretests as $quiz)
                                <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                    <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journal-check size-5" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M10.854 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 8.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                                            <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                                            <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 py-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('peserta.kelas.quiz.index', [$kelas, $quiz]) }}">
                                                <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $quiz->judul }}</h3>
                                                <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-orange-700">Pretest</span>
                                            </a>
                                        </div>
                                        @if ($quiz->deskripsi)
                                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                        @endif
                                        <p class="text-[11px] text-slate-500 mt-0.5">Durasi: {{ $quiz->waktu_pengerjaan }} menit · Nilai maks: {{ $quiz->nilai_maksimal }} · Status: {{ ucfirst($quiz->status) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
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
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ ($flowState['material_open'] ?? false) ? 'bg-sky-100 text-sky-800' : 'bg-slate-200 text-slate-700' }}">{{ ($flowState['material_open'] ?? false) ? 'Terbuka' : 'Terkunci' }}</span>
                </summary>

                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                    @if (($flowState['requirements']['materials'] ?? true) && ! ($flowState['material_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Materi akan terbuka setelah pretest selesai.</div>
                    @elseif (! ($flowState['requirements']['materials'] ?? true))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Materi tidak diwajibkan pada alur kelas ini.</div>
                    @elseif ($materiPembelajaran->isEmpty())
                        <div class="text-sm text-slate-500 pl-11">Tidak ada referensi maupun materi yang diunggah.</div>
                    @else
                        @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                            @php
                                $canAccess = $flowState['material_open'] ?? false;

                                $iconConfig = [
                                    'pdf' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'],
                                    'ppt' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'icon' => 'M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125H3.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm0 9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125H3.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm11.25-9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6.375c-.621 0-1.125-.504-1.125-1.125v-3.75zm0 9.75c0-.621.504-1.125 1.125-1.125h6.375c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6.375c-.621 0-1.125-.504-1.125-1.125v-3.75Z'],
                                    'video' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'icon' => 'M27 6.75C27 5.505 25.995 4.5 24.75 4.5h-21C2.505 4.5 1.5 5.505 1.5 6.75v12c0 1.245 1.005 2.25 2.25 2.25h21c1.245 0 2.25-1.005 2.25-2.25v-12zm-9 6l-6-4.5v9l6-4.5z'],
                                    'artikel' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-600', 'icon' => 'M12 6.253v13m0-13C6.504 6.232 2.118 7.924 2.118 10.319c0 2.396 4.386 4.088 9.882 4.088.9 0 1.769-.066 2.646-.15m0-13c5.496.019 9.882 1.711 9.882 4.088 0 2.376-4.386 4.066-9.882 4.088m.006 5.501c.934.074 1.851.123 2.75.12 5.384 0 9.748-1.595 9.748-3.565 0-2.834-4.716-5.181-10.423-5.181-.243 0-.484.015-.722.04m0 0c-.263-.015-.526-.023-.79-.023C6.36 16.5 2.25 18.82 2.25 21.5c0 3.5 3.612 6.5 8.25 6.5 3.263 0 6.06-1.765 7.346-4.245.673-1.542.972-3.2.972-4.991 0-.188-.007-.375-.022-.56m-4.194-11.604a23.848 23.848 0 003.909 4.882m-7.381 0a23.847 23.847 0 00-4.167-4.604'],
                                    'link' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'icon' => 'M13.19 8.688a4.5 4.5 0 0 1 8.436 0l-3.77 2.192a2.25 2.25 0 0 0-1.897-1.03 2.25 2.25 0 0 0-1.897 1.03l-3.872-2.192zm0 7.776l3.872 2.192a2.25 2.25 0 0 0 1.897 1.03 2.25 2.25 0 0 0 1.897-1.03l3.77 2.192a4.5 4.5 0 0 1-8.436 0zM9.06 9.47l-.47.47a2.25 2.25 0 1 0 3.182 3.182l1.414-1.415M9.172 16.172a4.5 4.5 0 0 1 6.364-6.364l1.414 1.414a7.5 7.5 0 1 1-10.606 0L9.172 9.172zm9.9-3.536a2.25 2.25 0 1 0-3.182-3.182m0 0l-1.414 1.414M15.75 9.75h6m-6 3h6'],
                                ];
                                
                                $currentConfig = $iconConfig[$materi->tipe] ?? $iconConfig['artikel'];
                            @endphp
                            
                            @if ($canAccess)
                                <!-- Accessible Material Card -->
                                <div class="mb-4">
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
                                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                                        <a href="{{ route('peserta.kelas.materi.view', [$kelas, $materi]) }}" class="inline-flex items-center justify-center rounded bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Buka materi</a>
                                                        <a href="{{ route('peserta.kelas.materi.download', [$kelas, $materi]) }}" class="inline-flex items-center justify-center rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Unduh {{ strtoupper($extension) }}</a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="ml-14 mt-2 text-left">
                                            <div class="flex flex-wrap gap-3">
                                                <a href="{{ route('peserta.kelas.materi.view', [$kelas, $materi]) }}" class="text-xs font-medium text-slate-700 hover:text-slate-900 hover:underline">Buka materi</a>
                                                <a href="{{ route('peserta.kelas.materi.download', [$kelas, $materi]) }}" class="text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline">Unduh file</a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- Locked Material Card -->
                                <div class="mb-4 rounded-xl border border-amber-200 bg-linear-to-r from-amber-50 to-white p-4 shadow-sm">
                                    <div class="flex items-start gap-4">
                                        <div class="rounded-lg bg-amber-100 p-2.5 text-amber-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-amber-950 text-base font-semibold">{{ $materi->judul }}</h3>
                                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-amber-800">Terkunci</span>
                                            </div>
                                            <p class="text-sm text-amber-800 mt-1">Materi Pertemuan {{ $materi->pertemuan }} belum dapat dibuka.</p>
                                            <p class="text-xs text-amber-700 mt-2">Selesaikan langkah sebelumnya agar materi ini otomatis terbuka.</p>
                                            @if (!empty($accessiblePertemuan))
                                                <p class="text-xs text-amber-600 mt-1">Presensi yang sudah selesai: {{ implode(', ', $accessiblePertemuan) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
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
                    @if (($flowState['requirements']['discussion'] ?? true) && ! ($flowState['discussion_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Diskusi akan terbuka setelah materi selesai dipelajari.</div>
                    @elseif (! ($flowState['requirements']['discussion'] ?? true))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Diskusi tidak diwajibkan pada alur kelas ini.</div>
                    @elseif ($diskusiKelas->isEmpty())
                        <div class="text-sm text-slate-500 pl-11">Tidak ada diskusi.</div>
                    @else
                        @foreach ($diskusiKelas as $diskusi)
                            <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                    </svg>
                                </div>
                                <div class="flex-1 py-1">
                                    <a href="{{ route('peserta.kelas.diskusi.index', [$kelas, $diskusi]) }}" class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ str_replace('Diskusi: ', '', $diskusi->judul) }}</a>
                                    <p class="text-sm font-semibold text-slate-600 mt-1">Deskripsi: <span class="font-normal">{{ $diskusi->deskripsi }}</span></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Dibuat: {{ $diskusi->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
                                    @if ($flowState['discussion_open'] ?? false)
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @if ($diskusi->file)
                                                <form method="POST" action="{{ route('pesertakelas.materi.download', [$kelas, $diskusi]) }}">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center rounded bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">Unduh file</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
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
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ ($flowState['posttest_open'] ?? false) ? 'bg-violet-100 text-violet-800' : 'bg-slate-200 text-slate-700' }}">{{ ($flowState['posttest_open'] ?? false) ? 'Terbuka' : 'Terkunci' }}</span>
                </summary>
                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                    @if (($flowState['requirements']['posttest'] ?? true) && ! ($flowState['posttest_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Post Test akan terbuka setelah tahap sebelumnya selesai.</div>
                    @elseif (! ($flowState['requirements']['posttest'] ?? true))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Post Test tidak diwajibkan pada alur kelas ini.</div>
                    @else
                        @if ($posttests->isEmpty())
                            <div class="text-sm text-slate-500 pl-11">Tidak ada Post Test.</div>
                        @else
                            @foreach ($posttests as $quiz)
                                <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                    <div class="bg-violet-100 text-violet-600 p-2.5 rounded shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-text size-6" viewBox="0 0 16 16">
                                            <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z"/>
                                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 py-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('peserta.kelas.quiz.index', [$kelas, $quiz]) }}">
                                                <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $quiz->judul }}</h3>
                                            </a>
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-400">Post Test</span>
                                        @if ($quiz->deskripsi)
                                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $quiz->deskripsi }}</p>
                                        @endif
                                        <p class="text-[11px] text-slate-500 mt-0.5">Durasi: {{ $quiz->waktu_pengerjaan }} menit · Nilai maks: {{ $quiz->nilai_maksimal }} · Status: {{ ucfirst($quiz->status) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
            </details>

            <!-- evaluasi -->
            <details class="group mb-5" open>
                <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                        <h2 class="text-xl font-medium tracking-tight">Evaluasi</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ ($flowState['evaluation_submitted'] ?? false) ? 'bg-emerald-100 text-emerald-800' : (($flowState['evaluation_open'] ?? false) ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">
                        {{ ($flowState['evaluation_submitted'] ?? false) ? 'Terkirim' : (($flowState['evaluation_open'] ?? false) ? 'Terbuka' : 'Terkunci') }}
                    </span>
                </summary>

                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                    @if (($flowState['requirements']['evaluation'] ?? true) && ! ($flowState['evaluation_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Evaluasi akan terbuka setelah tahap sebelumnya selesai.</div>
                    @elseif (! ($flowState['requirements']['evaluation'] ?? true))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Evaluasi tidak diwajibkan pada alur kelas ini.</div>
                    @elseif ($evaluasiKelas->isEmpty())
                        <div class="text-sm text-slate-500 pl-11">Tidak ada evaluasi.</div>
                    @else
                        <div class="space-y-3">
                            @foreach ($evaluasiKelas as $evaluasi)
                                <div class="flex items-start gap-4 rounded-md p-2 transition hover:bg-slate-50">
                                    <div class="bg-amber-100 text-amber-600 p-2.5 rounded shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 py-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('peserta.kelas.evaluasi.index', ['kelas' => $kelas, 'materi' => $evaluasi]) }}" class="text-blue-600 hover:underline">
                                                <h3 class="text-blue-800 text-base font-semibold leading-tight">{{ preg_replace('/^Evaluasi:\s*/i', '', $evaluasi->judul) }}</h3>
                                            </a>
                                            @if ($evaluasi->url)
                                                <a href="{{ $evaluasi->url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-amber-700 hover:underline">Buka link</a>
                                            @endif
                                        </div>
                                        @if ($evaluasi->isi)
                                            <p class="text-sm text-slate-600 mt-1 line-clamp-3">{{ $evaluasi->isi }}</p>
                                        @endif
                                        <p class="text-[11px] text-slate-500 mt-0.5">Dibuat: {{ $evaluasi->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if (! ($flowState['evaluation_submitted'] ?? false))
                            <form method="POST" action="{{ route('peserta.kelas.evaluasi.submit', $kelas) }}" class="mt-3">
                                @csrf
                                <button type="submit" class="inline-flex items-center rounded bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Kirim evaluasi</button>
                            </form>
                        @else
                            <p class="mt-3 text-sm font-semibold text-emerald-700">Evaluasi sudah dikirim.</p>
                        @endif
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
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ ($flowState['assignment_open'] ?? false) ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-200 text-slate-700' }}">{{ ($flowState['assignment_open'] ?? false) ? 'Terbuka' : 'Terkunci' }}</span>
                </summary>

                <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-4">
                    @if (! ($flowState['assignment_open'] ?? false))
                        <div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Penugasan akan terbuka setelah evaluasi dikirim.</div>
                    @elseif ($kelas->tugas->isEmpty())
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
</x-layouts.app>
