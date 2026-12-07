<x-layouts.app>
<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header Banner Claymorphic Blue -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
            <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
            <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="chart-bar" class="size-3.5" />
                        <span>Admin · Monitoring</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Monitoring & Analitik Pembelajaran</h1>
                    <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                        Pantau ketuntasan modul peserta tiap kelas, keaktifan platform, serta ekspor data rekapitulasi.
                    </p>
                </div>
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white/90 hover:bg-white px-5 py-3 text-xs font-black text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <flux:icon name="home" class="size-4" />
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Metric Cards Claymorphic -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total User</span>
                    <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="users" class="size-4 text-slate-900" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalUsers }}</p>
                <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">{{ $totalMentors }} mentor · {{ $totalPeserta }} peserta</span>
            </div>

            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Program Pelatihan</span>
                    <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="briefcase" class="size-4 text-slate-900" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalPrograms }}</p>
                <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Bidang pelatihan UKM</span>
            </div>

            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Kelas Aktif</span>
                    <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="book-open" class="size-4 text-slate-900" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ $activeClasses }} / {{ $totalClasses }}</p>
                <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Sedang berlangsung</span>
            </div>

            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Enrollment</span>
                    <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-purple-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="academic-cap" class="size-4 text-slate-900" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalEnrollments }}</p>
                <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Pendaftaran peserta kelas</span>
            </div>
        </div>

        <!-- SEKSI MONITORING PROGRESS KELAS -->
        <div id="monitoring-progres" class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b-2 border-slate-100 pb-5 mb-6">
                <div>
                    <div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="chart-pie" class="size-3.5" />
                        <span>Progres Belajar</span>
                    </div>
                    <h2 class="mt-2 text-xl font-black text-slate-900">Monitoring Progress Peserta Kelas</h2>
                    <p class="text-xs sm:text-sm font-bold text-slate-500">
                        Pilih kelas untuk memantau detail capaian 7 tahapan belajar (presensi, pretest, materi, diskusi, post test, evaluasi, tugas) masing-masing peserta.
                    </p>
                </div>

                {{-- Filter Kelas --}}
                <div class="shrink-0">
                    <form method="GET" action="{{ route('admin.laporan.index') }}#monitoring-progres" class="flex items-center gap-2">
                        <select name="kelas_id" onchange="this.form.submit()" class="rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none">
                            <option value="">-- Pilih Kelas untuk Detail Peserta --</option>
                            @foreach ($classes as $k)
                                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>
                                    {{ $k->nama }} ({{ $k->enrollments->count() }} Peserta)
                                </option>
                            @endforeach
                        </select>
                        @if (request('kelas_id'))
                            <a href="{{ route('admin.laporan.index') }}#monitoring-progres" class="rounded-xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-2 text-xs font-black text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            {{-- Detail Peserta jika kelas dipilih --}}
            @if ($selectedKelas)
                <div class="space-y-4 mb-8 rounded-2xl border-2 border-slate-900 bg-sky-50/50 p-5 shadow-[2px_2px_0px_0px_#0f172a]">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <span class="rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                                Detail Kelas Terpilih
                            </span>
                            <h3 class="text-lg font-black text-slate-900 mt-1">{{ $selectedKelas->nama }}</h3>
                            <p class="text-xs font-bold text-slate-600">Mentor: {{ $selectedKelas->mentor?->name ?? 'Belum ada mentor' }} · {{ $participantsProgress->count() }} Peserta Terdaftar</p>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Hijau = Tuntas</span>
                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-slate-300"></span> Abu-abu = Belum</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border-2 border-slate-900 bg-white">
                        <table class="min-w-full divide-y-2 divide-slate-900">
                            <thead class="bg-sky-200">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-900">Peserta</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Presensi</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Pretest</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Materi</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Diskusi</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Post Test</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Evaluasi</th>
                                    <th class="px-2 py-3 text-center text-xs font-black uppercase text-slate-900">Tugas</th>
                                    <th class="px-4 py-3 text-right text-xs font-black uppercase text-slate-900">Ketuntasan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-slate-100">
                                @forelse ($participantsProgress as $pItem)
                                    @php
                                        $user = $pItem['peserta'];
                                        $pct = $pItem['percentage'];
                                    @endphp
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="px-4 py-3">
                                            <p class="font-black text-sm text-slate-900">{{ $user->name ?? 'Peserta' }}</p>
                                            <p class="text-xs text-slate-500">{{ $user->email ?? '-' }}</p>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['attendance_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['attendance_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['pretest_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['pretest_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['material_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['material_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['discussion_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['discussion_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['posttest_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['posttest_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['evaluation_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['evaluation_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border {{ $pItem['assignment_done'] ? 'border-slate-900 bg-emerald-300 text-slate-950 font-black' : 'border-slate-300 bg-slate-100 text-slate-400' }} text-xs">
                                                {{ $pItem['assignment_done'] ? '✓' : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <div class="h-2 w-16 rounded-full border border-slate-900 bg-slate-100 overflow-hidden">
                                                    <div class="h-full {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="text-xs font-black {{ $pct >= 100 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $pct }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-4 py-6 text-center text-xs font-bold text-slate-400">
                                            Belum ada peserta yang mendaftar pada kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Ringkasan Progres Seluruh Kelas --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($classesWithProgress as $cItem)
                    @php
                        $k = $cItem['kelas'];
                        $avg = $cItem['avg_progress'];
                    @endphp
                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h4 class="font-black text-sm text-slate-900 truncate">{{ $k->nama }}</h4>
                                <p class="text-[11px] font-bold text-blue-700 truncate">{{ $k->program?->nama }}</p>
                            </div>
                            <span class="shrink-0 rounded-full border border-slate-900 bg-sky-200 px-2 py-0.5 text-[10px] font-black text-slate-900">
                                {{ $cItem['total_peserta'] }} Peserta
                            </span>
                        </div>

                        <div class="mt-3 space-y-1">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-slate-500">Progres Rata-rata</span>
                                <span class="font-black text-blue-700">{{ $avg }}%</span>
                            </div>
                            <div class="h-3 w-full rounded-full border border-slate-900 bg-white p-0.5 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500" style="width: {{ $avg }}%"></div>
                            </div>
                        </div>

                        <div class="mt-3 flex items-center justify-between pt-2 border-t border-slate-200 text-[11px] font-bold">
                            <span class="text-emerald-700">{{ $cItem['completed_count'] }} Tuntas</span>
                            <a href="{{ route('admin.laporan.index', ['kelas_id' => $k->id]) }}#monitoring-progres" class="text-blue-700 hover:text-blue-900 font-black inline-flex items-center gap-1">
                                <span>Lihat Detail</span>
                                <flux:icon name="arrow-right" class="size-3" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Ekspor Data Card Claymorphic -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="arrow-down-tray" class="size-3.5" />
                        <span>Ekspor Laporan</span>
                    </div>
                    <h2 class="mt-2 text-xl font-black text-slate-900">Unduh Rekapitulasi Data</h2>
                    <p class="mt-0.5 text-xs font-bold text-slate-500">File format CSV dapat langsung dibuka di Microsoft Excel atau Google Sheets.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.laporan.export-users') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-5 py-3 text-xs font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <flux:icon name="arrow-down-tray" class="size-4" />
                        <span>Export User CSV</span>
                    </a>
                    <a href="{{ route('admin.laporan.export-classes') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-5 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <flux:icon name="arrow-down-tray" class="size-4" />
                        <span>Export Kelas CSV</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2 Column Overview Cards -->
        <div class="grid gap-8 lg:grid-cols-2">
            <!-- Keaktifan Kelas -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
                <div class="border-b-2 border-slate-900 bg-slate-50 px-6 py-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Keaktifan Kelas</h2>
                        <p class="text-xs font-bold text-slate-500">Daftar kelas dan jumlah peserta terdaftar</p>
                    </div>
                    <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        {{ $classes->count() }} Kelas
                    </span>
                </div>
                <div class="divide-y-2 divide-slate-100 max-h-96 overflow-y-auto">
                    @foreach ($classes as $kelas)
                        <div class="px-6 py-4 hover:bg-sky-50/40 transition-colors">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <p class="font-black text-slate-900 truncate">{{ $kelas->nama }}</p>
                                    <p class="text-xs font-bold text-blue-700 truncate">{{ $kelas->program?->nama }} · Mentor: {{ $kelas->mentor?->name ?? 'Belum ada' }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-block rounded-full border-2 border-slate-900 bg-slate-100 px-2.5 py-0.5 text-xs font-black text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">
                                        {{ $kelas->enrollments->count() }} Peserta
                                    </span>
                                    <span class="block mt-1 text-[11px] font-bold {{ $kelas->status === 'aktif' ? 'text-emerald-600' : 'text-slate-500' }}">
                                        {{ ucfirst($kelas->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pengumuman Terbaru -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
                <div class="border-b-2 border-slate-900 bg-slate-50 px-6 py-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Pengumuman Terbaru</h2>
                        <p class="text-xs font-bold text-slate-500">Siaran informasi paling aktual</p>
                    </div>
                    <span class="rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        {{ $announcements->count() }} Terkirim
                    </span>
                </div>
                <div class="divide-y-2 divide-slate-100 max-h-96 overflow-y-auto">
                    @foreach ($announcements as $announcement)
                        <div class="px-6 py-4 hover:bg-sky-50/40 transition-colors">
                            <p class="font-black text-slate-900">{{ $announcement->judul }}</p>
                            <div class="mt-1 flex items-center gap-2 text-xs font-bold text-slate-500">
                                <span class="rounded-full border border-slate-900 bg-sky-100 px-2 py-0.2 text-[10px] font-black text-slate-900">
                                    Target: {{ ucfirst($announcement->target) }}
                                </span>
                                <span>· {{ $announcement->published_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
</x-layouts.app>
