<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <!-- Playful Claymorphic Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <!-- Background playful floating clay shapes -->
                <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full border-2 border-slate-900/30 bg-white/10 blur-xs"></div>
                <div class="absolute right-36 bottom-2 h-28 w-28 rounded-3xl border-2 border-slate-900/20 bg-sky-300/20 rotate-12"></div>
                <div class="absolute left-1/3 top-2 h-16 w-32 rounded-full bg-white/10 -rotate-6"></div>

                <div class="relative flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-emerald-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-3">
                            <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            <span>E-Learning Balatkop UKM</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white drop-shadow-xs">
                            Dashboard Peserta
                        </h1>
                        <p class="mt-1.5 max-w-xl text-xs sm:text-sm font-medium text-blue-100">
                            Selamat datang, <span class="font-bold underline decoration-sky-300 underline-offset-2">{{ auth()->user()->name }}</span>! Pantau jadwal pelatihan dan progres belajarmu.
                        </p>
                    </div>

                    <!-- 3 Playful Claymorphic Stat Badges -->
                    <div class="grid w-full gap-3 sm:w-auto sm:grid-cols-3">
                        <div class="rounded-2xl border-2 border-slate-900 bg-sky-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Terdaftar</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $totalClasses }}</p>
                        </div>
                        <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Aktif</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $activeClasses }}</p>
                        </div>
                        <div class="rounded-2xl border-2 border-slate-900 bg-amber-200 px-4 py-3 text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-center sm:text-right">
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-700">Selesai</p>
                            <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $completedClasses }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Playful Timeline Section -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]" id="timeline">
                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="clock" class="size-4.5" />
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Timeline &amp; Agenda</h2>
                    </div>
                    <span class="text-xs font-bold text-slate-500">Aktivitas pembelajaran terdekat</span>
                </div>

                <div class="grid gap-3 md:grid-cols-[auto_auto_1fr] md:items-center">
                    <select class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" aria-label="Rentang waktu timeline">
                        <option>Next 7 days</option>
                        <option>Today</option>
                        <option>This month</option>
                    </select>

                    <select class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" aria-label="Urutkan timeline">
                        <option>Sort by dates</option>
                        <option>Sort by type</option>
                    </select>

                    <div class="relative">
                        <input
                            type="search"
                            id="timeline-search"
                            class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 pl-9 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 focus:bg-white focus:outline-hidden"
                            placeholder="Cari aktivitas atau nama kelas..."
                        >
                        <flux:icon name="magnifying-glass" class="size-4 absolute left-3 top-2.5 text-slate-500" />
                    </div>
                </div>

                <div class="mt-6">
                    @if ($timelineItems->isEmpty())
                        <div class="flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-300 py-10 text-center text-slate-400">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-slate-100 text-lg font-black text-slate-700 shadow-[2px_2px_0px_0px_#0f172a]">TL</div>
                            <p class="text-sm font-bold text-slate-600">Tidak ada aktivitas yang memerlukan tindakan</p>
                        </div>
                    @else
                        <div class="space-y-3" id="timeline-list">
                            @foreach ($timelineItems as $item)
                                @php
                                    $color = $item['color'] ?? 'blue';
                                    $badgeBg = match($color) {
                                        'emerald', 'green' => 'bg-emerald-300 text-slate-950',
                                        'amber', 'yellow' => 'bg-amber-300 text-slate-950',
                                        'rose', 'red' => 'bg-rose-300 text-slate-950',
                                        'indigo', 'purple' => 'bg-indigo-300 text-slate-950',
                                        default => 'bg-sky-300 text-slate-950',
                                    };
                                @endphp
                                <article data-timeline-item class="rounded-2xl border-2 border-slate-900 bg-white p-4 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-50/60 hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <span class="inline-block rounded-full border-2 border-slate-900 {{ $badgeBg }} px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider shadow-[1px_1px_0px_0px_#0f172a]">
                                                {{ $item['type'] }}
                                            </span>
                                            <h3 class="mt-1.5 text-base font-black text-slate-900">{{ $item['title'] }}</h3>
                                            <p class="mt-1 text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">{{ $item['description'] }}</p>
                                        </div>
                                        <div class="text-xs sm:text-right shrink-0 mt-2 sm:mt-0">
                                            <span class="font-bold text-slate-600 block">{{ $item['date'] }}</span>
                                            <span class="mt-1 inline-flex rounded-full border-2 border-slate-900 bg-slate-100 px-2.5 py-0.5 font-bold text-slate-800 shadow-[1px_1px_0px_0px_#0f172a]">
                                                {{ $item['target'] ?? 'Peserta' }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div id="timeline-empty-search" class="hidden py-8 text-center text-sm font-bold text-slate-500">
                            Tidak ada aktivitas yang sesuai dengan pencarian.
                        </div>
                    @endif
                </div>
            </section>

            <!-- Akses Cepat in Playful Style -->
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mb-3 flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-blue-600 inline-block"></span>
                    <span>Akses Cepat</span>
                </h2>
                <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="{{ route('peserta.absensi.index') }}" class="group flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-emerald-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="check" class="size-4.5" />
                        </span>
                        <span>Presensi Peserta</span>
                    </a>

                    <a href="{{ route('peserta.kelas.index') }}" class="group flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="book-open" class="size-4.5" />
                        </span>
                        <span>Cari Kelas Baru</span>
                    </a>

                    <a href="{{ route('peserta.progress') }}" class="group flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-indigo-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="chart-bar" class="size-4.5" />
                        </span>
                        <span>Progress Belajar</span>
                    </a>

                    <a href="{{ route('peserta.pengumuman.index') }}" class="group flex items-center rounded-2xl border-2 border-slate-900 bg-white p-4 font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-amber-100 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-300 text-slate-950 mr-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="bell" class="size-4.5" />
                        </span>
                        <span>Pengumuman</span>
                    </a>
                </section>
            </div>

            <!-- Playful Calendar Section -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]" id="calendar">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-300 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="calendar" class="size-4.5" />
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Kalender Pelatihan</h2>
                    </div>

                    <a href="{{ route('peserta.jadwal') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 px-5 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:bg-blue-500 hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="plus" class="size-3.5" />
                        <span>Lihat Semua Jadwal</span>
                    </a>
                </div>

                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <select class="w-full sm:max-w-xs rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden" aria-label="Filter kelas kalender">
                        <option>Semua Kelas Pelatihan</option>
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
                                                <div class="mx-auto mt-1 flex justify-center gap-1">
                                                    @if ($day['hasClass'])
                                                        <span class="h-2 w-2 rounded-full border border-slate-900 bg-blue-500" title="Jadwal Kelas"></span>
                                                    @endif
                                                    @if (!empty($day['hasPresensi']) && $day['hasPresensi'])
                                                        <span class="h-2 w-2 rounded-full border border-slate-900 bg-emerald-400" title="Presensi Dibuka"></span>
                                                    @endif
                                                    @if (!empty($day['hasTugas']) && $day['hasTugas'])
                                                        <span class="h-2 w-2 rounded-full border border-slate-900 bg-rose-500" title="Deadline Tugas"></span>
                                                    @endif
                                                </div>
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
                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]"><span class="h-2 w-2 rounded-full bg-blue-500 border border-slate-900"></span> Jadwal kelas</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]"><span class="h-2 w-2 rounded-full bg-emerald-500 border border-slate-900"></span> Presensi terbuka</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-100 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]"><span class="h-2 w-2 rounded-full bg-rose-500 border border-slate-900"></span> Deadline Tugas</span>
                </div>
            </section>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('timeline-search');
            const items = Array.from(document.querySelectorAll('[data-timeline-item]'));
            const emptySearch = document.getElementById('timeline-empty-search');

            if (!searchInput || items.length === 0 || !emptySearch) {
                return;
            }

            searchInput.addEventListener('input', function () {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                items.forEach(function (item) {
                    const text = item.textContent.toLowerCase();
                    const isVisible = text.includes(query);
                    item.classList.toggle('hidden', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                emptySearch.classList.toggle('hidden', visibleCount > 0);
            });
        });
    </script>
</x-layouts.app>
