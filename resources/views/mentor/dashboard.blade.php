<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <!-- Playful Claymorphic Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full border-2 border-slate-900/30 bg-white/10 blur-xs"></div>
                <div class="absolute right-36 bottom-2 h-28 w-28 rounded-3xl border-2 border-slate-900/20 bg-sky-300/20 rotate-12"></div>
                <div class="absolute left-1/3 top-2 h-16 w-32 rounded-full bg-white/10 -rotate-6"></div>

                <div class="relative flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-emerald-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-3">
                            <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            <span>Panel Pengajar &amp; Instruktur</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white drop-shadow-xs">
                            Dashboard Mentor
                        </h1>
                        <p class="mt-1.5 max-w-xl text-xs sm:text-sm font-medium text-blue-100">
                            Kelola kelas, materi, presensi, dan pantau perkembangan wirausaha peserta binaanmu.
                        </p>
                    </div>

                    <!-- 3 Stat Badges in Hero -->
                    <div class="grid w-full gap-3 sm:w-auto sm:grid-cols-3">
                        <div class="rounded-2xl border-2 border-slate-900 bg-sky-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Kelas</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $totalClasses }}</p>
                        </div>
                        <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Peserta</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $totalPeserta }}</p>
                        </div>
                        <div class="rounded-2xl border-2 border-slate-900 bg-amber-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Kelas Aktif</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $activeClasses }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4 Metric Cards in Playful Claymorphic Style -->
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Kelas Dikelola</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-100 text-blue-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="book-open" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalClasses }}</p>
                    <p class="mt-1.5 text-xs font-bold text-slate-500">Semua kelas di bawah mentor Anda</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Peserta Aktif</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-100 text-emerald-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="users" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalPeserta }}</p>
                    <p class="mt-1.5 text-xs font-bold text-slate-500">Total peserta pada kelas Anda</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Materi &amp; Tugas</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-100 text-amber-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="document-text" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $activeClasses }}</p>
                    <p class="mt-1.5 text-xs font-bold text-slate-500">Kelas aktif untuk materi baru</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Aksi Cepat</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 text-sky-800 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="bolt" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">4</p>
                    <p class="mt-1.5 text-xs font-bold text-slate-500">Kelas, presensi, pengumuman, materi</p>
                </article>
            </section>

            <!-- Timeline: Kelas Terbaru & Pengumuman -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]" id="timeline">
                <div class="mb-5 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="clock" class="size-4.5" />
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Timeline Pengajaran</h2>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <!-- Kelas Terbaru -->
                    <div>
                        <h3 class="mb-3 text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            <span>Kelas Terbaru Ditugaskan</span>
                        </h3>
                        <div class="space-y-3">
                            @forelse ($recentClasses as $kelas)
                                <a href="{{ route('mentor.kelas.show', $kelas->id) }}" class="block rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-50/70 hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all group">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-black text-slate-900 group-hover:text-blue-700">{{ $kelas->nama }}</p>
                                            <p class="truncate text-xs font-semibold text-slate-500 mt-0.5">{{ $kelas->program?->nama ?? '-' }}</p>
                                        </div>
                                        <span class="inline-flex rounded-full border-2 border-slate-900 px-2.5 py-0.5 text-[10px] font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $kelas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($kelas->status === 'draft' ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                                            {{ ucfirst($kelas->status) }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-[11px] font-bold text-slate-400">{{ $kelas->created_at->diffForHumans() }}</p>
                                </a>
                            @empty
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm font-bold text-slate-500">
                                    Belum ada kelas terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Pengumuman -->
                    <div>
                        <h3 class="mb-3 text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            <span>Pengumuman Terkini</span>
                        </h3>
                        <div class="space-y-3">
                            @forelse ($recentAnnouncements as $announcement)
                                <article class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[3px_3px_0px_0px_#0f172a]">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-black text-slate-900">{{ $announcement->judul }}</p>
                                            <p class="truncate text-xs font-semibold text-slate-500 mt-0.5">{{ $announcement->creator?->name ?? 'Admin' }}</p>
                                        </div>
                                        <span class="inline-flex rounded-full border-2 border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black text-slate-900 uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                            {{ ucfirst($announcement->target) }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-xs font-medium text-slate-600 line-clamp-2 leading-relaxed">{{ $announcement->isi }}</p>
                                    @if ($announcement->image_path)
                                        <div class="mt-2.5 flex items-center justify-between pt-2 border-t border-slate-200">
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-600">
                                                <svg class="size-3 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                                                </svg>
                                                <span>Lampiran {{ $announcement->isPdf() ? 'PDF' : 'gambar' }}</span>
                                            </span>
                                            <button
                                                type="button"
                                                data-announcement-modal-trigger
                                                data-url="{{ route('pengumuman.file.show', $announcement) }}"
                                                data-type="{{ $announcement->isPdf() ? 'pdf' : ($announcement->isImage() ? 'image' : 'file') }}"
                                                data-title="{{ $announcement->judul }}"
                                                data-download="{{ route('pengumuman.file.download', $announcement) }}"
                                                data-filename="{{ $announcement->fileName() }}"
                                                class="text-[11px] font-black text-blue-600 hover:underline cursor-pointer"
                                            >
                                                Lihat File &rarr;
                                            </button>
                                        </div>
                                    @endif
                                </article>
                            @empty
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm font-bold text-slate-500">
                                    Belum ada pengumuman.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <!-- Calendar Section -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]" id="calendar">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="calendar" class="size-4.5" />
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Jadwal Mengajar</h2>
                    </div>

                    <a href="{{ route('mentor.kelas.index') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 px-5 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:bg-blue-500 hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="plus" class="size-3.5" />
                        <span>Kelola Kelas</span>
                    </a>
                </div>

                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <select class="w-full sm:max-w-xs rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden" aria-label="Filter kelas mentor">
                        <option>Semua Kelas Diampu</option>
                    </select>

                    <div class="flex items-center justify-between sm:justify-end gap-3 text-sm font-bold text-slate-700">
                        <span class="rounded-xl border-2 border-slate-900 bg-slate-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]">&lsaquo; {{ $calendarPreviousMonthLabel }}</span>
                        <h3 class="text-lg sm:text-xl font-black text-blue-900 px-2">{{ $calendarMonthLabel }}</h3>
                        <span class="rounded-xl border-2 border-slate-900 bg-slate-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]">{{ $calendarNextMonthLabel }} &rsaquo;</span>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border-2 border-slate-900 bg-white p-2 shadow-[3px_3px_0px_0px_#0f172a]">
                    <table class="w-full min-w-160 border-separate border-spacing-1 text-center text-sm">
                        <thead>
                            <tr class="text-slate-800 font-black">
                                <th class="p-2 text-xs sm:text-sm">Sen</th>
                                <th class="p-2 text-xs sm:text-sm">Sel</th>
                                <th class="p-2 text-xs sm:text-sm">Rab</th>
                                <th class="p-2 text-xs sm:text-sm">Kam</th>
                                <th class="p-2 text-xs sm:text-sm">Jum</th>
                                <th class="p-2 text-xs sm:text-sm text-blue-700">Sab</th>
                                <th class="p-2 text-xs sm:text-sm text-rose-600">Min</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($calendarWeeks as $week)
                                <tr>
                                    @foreach ($week as $day)
                                        <td class="h-16 rounded-xl border border-slate-200/80 bg-slate-50/50 p-1 align-top hover:bg-sky-50 transition">
                                            @if ($day)
                                                <div class="mx-auto mt-1 flex w-fit items-center justify-center">
                                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-xl text-xs font-black {{ $day['isToday'] ? 'border-2 border-slate-900 bg-blue-600 text-white shadow-[2px_2px_0px_0px_#0f172a]' : 'text-slate-700' }}">
                                                        {{ $day['day'] }}
                                                    </span>
                                                </div>
                                                @if ($day['hasClass'])
                                                    <div class="mx-auto mt-1 flex justify-center">
                                                        <span class="h-2 w-2 rounded-full border border-slate-900 bg-indigo-600 shadow-xs" title="Jadwal Kelas"></span>
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 flex flex-wrap gap-2 text-xs font-bold text-slate-800">
                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-blue-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]"><span class="h-2 w-2 rounded-full bg-blue-600 border border-slate-900"></span> Hari ini</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-indigo-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]"><span class="h-2 w-2 rounded-full bg-indigo-600 border border-slate-900"></span> Kelas mengajar aktif</span>
                </div>
            </section>

            <!-- Kelas Saya Table & Akses Cepat Grid -->
            <section class="grid gap-6 lg:grid-cols-[1fr_320px]">
                <!-- Table Kelas Saya -->
                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="mb-4">
                        <h2 class="text-lg font-black text-slate-900">Daftar Kelas Saya</h2>
                        <p class="text-xs font-bold text-slate-500">Ringkasan kelas yang Anda tangani</p>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                        <table class="min-w-full divide-y-2 divide-slate-900">
                            <thead class="bg-sky-200">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-900">Nama Kelas</th>
                                    <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-900">Program</th>
                                    <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-900">Peserta</th>
                                    <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-900">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y border-slate-200 bg-white">
                                @forelse ($myClasses as $kelas)
                                    <tr class="hover:bg-sky-50/70 transition">
                                        <td class="px-5 py-3.5">
                                            <p class="font-bold text-sm text-slate-900">{{ $kelas->nama }}</p>
                                            <p class="text-[11px] font-semibold text-slate-400">{{ $kelas->kapasitas }} kapasitas</p>
                                        </td>
                                        <td class="px-5 py-3.5 text-xs font-bold text-slate-600">{{ $kelas->program?->nama ?? '-' }}</td>
                                        <td class="px-5 py-3.5 text-xs font-black text-slate-900">{{ $kelas->enrollments->count() }} / {{ $kelas->kapasitas }}</td>
                                        <td class="px-5 py-3.5">
                                            <span class="inline-flex rounded-full border-2 border-slate-900 px-2.5 py-0.5 text-[10px] font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $kelas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($kelas->status === 'draft' ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                                                {{ ucfirst($kelas->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-sm font-bold text-slate-400">
                                            Belum ada kelas yang ditangani.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Akses Cepat Mentor -->
                <div class="space-y-3" id="akses-cepat">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-500">Akses Cepat Mentor</h3>
                    <a href="{{ route('mentor.kelas.index') }}" class="flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-blue-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="academic-cap" class="size-4.5" />
                        </span>
                        <span>Manajemen Kelas</span>
                    </a>

                    <a href="{{ route('mentor.absensi.index') }}" class="flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-emerald-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="check-badge" class="size-4.5" />
                        </span>
                        <span>Manajemen Presensi</span>
                    </a>

                    <a href="{{ route('mentor.pengumuman.index') }}" class="flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-amber-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="bell" class="size-4.5" />
                        </span>
                        <span>Pengumuman</span>
                    </a>

                    <a href="{{ route('mentor.dashboard') }}" class="flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-indigo-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="document-text" class="size-4.5" />
                        </span>
                        <span>Materi, Tugas, Nilai</span>
                    </a>
                </div>
            </section>

        </div>
    </div>
    <x-announcement-modal />
</x-layouts.app>
