<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="relative overflow-hidden rounded-none border border-blue-900 bg-linear-to-r from-blue-950 via-blue-900 to-blue-800 px-6 py-8 text-white sm:px-8">
                <div class="absolute -right-20 -top-20 h-52 w-52 rotate-12 rounded-none bg-white/10"></div>
                <div class="absolute right-28 top-4 h-40 w-40 -rotate-12 rounded-none bg-white/5"></div>
                <div class="absolute left-1/2 top-3 h-24 w-44 -translate-x-1/2 rotate-6 rounded-none bg-white/10"></div>

                <div class="relative flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-200">Dashboard Admin</p>
                        <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Dashboard</h1>
                        <p class="mt-2 max-w-2xl text-sm text-blue-100">
                            Kendalikan akun, program, kelas, pengumuman, dan laporan dari satu tampilan yang lebih rapi.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 text-right sm:w-auto sm:grid-cols-4">
                        <div class="rounded-none bg-white/10 px-4 py-3 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-blue-100">Akun</p>
                            <p class="mt-1 text-2xl font-bold">{{ $totalUsers }}</p>
                        </div>
                        <div class="rounded-none bg-white/10 px-4 py-3 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-blue-100">Program</p>
                            <p class="mt-1 text-2xl font-bold">{{ $totalPrograms }}</p>
                        </div>
                        <div class="rounded-none bg-white/10 px-4 py-3 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-blue-100">Kelas</p>
                            <p class="mt-1 text-2xl font-bold">{{ $totalClasses }}</p>
                        </div>
                        <div class="rounded-none bg-white/10 px-4 py-3 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-blue-100">Pengumuman</p>
                            <p class="mt-1 text-2xl font-bold">{{ $totalAnnouncements }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-4">
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Admin</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalAdmins }}</p>
                    <p class="mt-2 text-sm text-slate-500">Akun pengendali sistem</p>
                </article>

                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Mentor</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalMentors }}</p>
                    <p class="mt-2 text-sm text-slate-500">Pengelola pembelajaran</p>
                </article>

                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Peserta</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalPeserta }}</p>
                    <p class="mt-2 text-sm text-slate-500">Pengguna pembelajaran aktif</p>
                </article>

                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kelas Aktif</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $activeClasses }}</p>
                    <p class="mt-2 text-sm text-slate-500">Sedang berjalan saat ini</p>
                </article>
            </section>

            <section>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-800">Akses Cepat Admin</h2>
                </div>

                <div class="grid gap-4 lg:grid-cols-6">
                    <a href="{{ route('admin.akun.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="users" class="mr-2 size-4 text-blue-600" />
                        Kelola Pengguna
                    </a>
                    <a href="{{ route('admin.kelas.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="academic-cap" class="mr-2 size-4 text-indigo-600" />
                        Kelola Kelas
                    </a>
                    <a href="{{ route('admin.program.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="book-open" class="mr-2 size-4 text-emerald-600" />
                        Kelola Program
                    </a>
                    <a href="{{ route('admin.materi.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="document" class="mr-2 size-4 text-sky-600" />
                        Kelola Materi
                    </a>
                    <a href="{{ route('admin.tugas.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="clipboard" class="mr-2 size-4 text-violet-600" />
                        Kelola Tugas
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="flex items-center rounded-none border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-blue-50">
                        <flux:icon name="chart-bar" class="mr-2 size-4 text-amber-600" />
                        Lihat Laporan
                    </a>
                </div>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm sm:p-6" id="timeline">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-800">Timeline</h2>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Kelas Baru</h3>
                        <div class="space-y-3">
                            @forelse ($recentClasses as $kelas)
                                <article class="rounded-none border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $kelas->nama }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $kelas->program?->nama ?? '-' }}</p>
                                        </div>
                                        <span class="inline-flex rounded-none px-2 py-1 text-xs font-semibold {{ $kelas->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : ($kelas->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">
                                            {{ ucfirst($kelas->status) }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-xs text-slate-500">{{ $kelas->created_at->diffForHumans() }}</p>
                                </article>
                            @empty
                                <div class="rounded-none border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">
                                    Belum ada kelas baru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Pengumuman</h3>
                        <div class="space-y-3">
                            @forelse ($recentAnnouncements as $announcement)
                                <article class="rounded-none border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $announcement->judul }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $announcement->creator?->name ?? 'Admin' }}</p>
                                        </div>
                                        <span class="inline-flex rounded-none bg-sky-100 px-2 py-1 text-xs font-semibold text-sky-700">{{ ucfirst($announcement->target) }}</span>
                                    </div>
                                    <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500">{{ $announcement->isi }}</p>
                                </article>
                            @empty
                                <div class="rounded-none border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">
                                    Belum ada pengumuman.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm sm:p-6" id="calendar">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-800">Calendar</h2>
                    <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center justify-center rounded-none theme-btn-primary px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110">
                        New event
                    </a>
                </div>

                <div class="mb-4">
                    <select class="w-full max-w-xs rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700" aria-label="Filter kalender admin">
                        <option>All courses</option>
                    </select>
                </div>

                <div class="mb-3 flex items-center justify-between text-sm text-slate-500">
                    <span>&lsaquo; {{ $calendarPreviousMonthLabel }}</span>
                    <h3 class="text-2xl font-semibold text-slate-800">{{ $calendarMonthLabel }}</h3>
                    <span>{{ $calendarNextMonthLabel }} &rsaquo;</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-175 border-separate border-spacing-0 text-center text-sm">
                        <thead>
                            <tr class="text-slate-700">
                                <th class="border-b border-slate-200 px-2 py-2">Mon</th>
                                <th class="border-b border-slate-200 px-2 py-2">Tue</th>
                                <th class="border-b border-slate-200 px-2 py-2">Wed</th>
                                <th class="border-b border-slate-200 px-2 py-2">Thu</th>
                                <th class="border-b border-slate-200 px-2 py-2">Fri</th>
                                <th class="border-b border-slate-200 px-2 py-2">Sat</th>
                                <th class="border-b border-slate-200 px-2 py-2">Sun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($calendarWeeks as $week)
                                <tr>
                                    @foreach ($week as $day)
                                        <td class="h-16 border-b border-r border-slate-100 align-top">
                                            @if ($day)
                                                <div class="mx-auto mt-2 flex w-fit items-center justify-center">
                                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-none text-sm font-semibold {{ $day['isToday'] ? 'bg-blue-600 text-white' : 'text-slate-600' }}">
                                                        {{ $day['day'] }}
                                                    </span>
                                                </div>
                                                @if ($day['hasClass'])
                                                    <div class="mx-auto mt-1 h-1.5 w-1.5 rounded-none bg-blue-500"></div>
                                                @endif
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1 rounded-none bg-blue-50 px-3 py-1"><span class="h-2 w-2 rounded-none bg-blue-600"></span> Hari ini</span>
                    <span class="inline-flex items-center gap-1 rounded-none bg-slate-100 px-3 py-1"><span class="h-2 w-2 rounded-none bg-blue-500"></span> Kelas aktif terjadwal</span>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
