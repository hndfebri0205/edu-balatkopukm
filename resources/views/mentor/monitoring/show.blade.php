<x-layouts.app>
<div class="min-h-full bg-[#F0F5FF]">
    <div class="space-y-6 p-4 sm:p-6 lg:p-8">

        {{-- Hero Banner --}}
        <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            Monitoring Peserta
                        </span>
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            {{ $kelas->nama }}
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Detail Progress: {{ $kelas->nama }}</h1>
                    <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                        Pantau pencapaian tiap peserta mulai dari presensi, pretest, materi, diskusi, post test, evaluasi, hingga tugas.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('mentor.monitoring.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-2 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="arrow-left" class="size-4" />
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- 3 Metrik Kelas --}}
        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <p class="text-xs font-black uppercase tracking-wider text-slate-500">Total Peserta</p>
                <p class="mt-1.5 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalStudents }}</p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Terdaftar di kelas ini</p>
            </article>

            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <p class="text-xs font-black uppercase tracking-wider text-slate-500">Rata-rata Penyelesaian</p>
                <p class="mt-1.5 text-3xl font-black tracking-tight text-blue-600 tabular-nums">{{ $avgCompletion }}%</p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Dari 7 tahap pembelajaran</p>
            </article>

            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <p class="text-xs font-black uppercase tracking-wider text-slate-500">Peserta Tuntas (100%)</p>
                <p class="mt-1.5 text-3xl font-black tracking-tight text-emerald-600 tabular-nums">
                    {{ $studentsProgress->where('percentage', '>=', 100)->count() }}
                </p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Menyelesaikan seluruh alur</p>
            </article>
        </section>

        {{-- Tabel Progress Peserta --}}
        <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black text-slate-900">Rekap Tahapan Belajar Peserta</h2>
                    <p class="text-xs font-bold text-slate-500">Indikator hijau menunjukkan peserta telah menyelesaikan tahapan tersebut.</p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-900 bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                        <flux:icon name="information-circle" class="size-3.5 text-blue-600" />
                        <span>Presensi · Pretest · Materi · Diskusi · Post Test · Evaluasi · Tugas</span>
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                <table class="min-w-full divide-y-2 divide-slate-900">
                    <thead class="bg-sky-200">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Peserta</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Presensi</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Pretest</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Materi</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Diskusi</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Post Test</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Evaluasi</th>
                            <th class="px-3 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Tugas</th>
                            <th class="px-5 py-3.5 text-right text-xs font-black uppercase tracking-wider text-slate-900">Progres (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-slate-100 bg-white">
                        @forelse ($studentsProgress as $item)
                            @php
                                $peserta = $item['peserta'];
                                $pct = $item['percentage'];
                            @endphp
                            <tr class="hover:bg-blue-50/50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-100 font-black text-indigo-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] text-xs">
                                            {{ $peserta ? $peserta->initials() : '?' }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-black text-slate-900 truncate">{{ $peserta->name ?? 'Peserta' }}</p>
                                            <p class="text-xs font-bold text-slate-500 truncate">{{ $peserta->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Presensi --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['attendance_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Presensi selesai">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum presensi">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Pretest --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['pretest_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Pretest selesai">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum pretest">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Materi --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['material_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Materi selesai dibuka">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum tuntas materi">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Diskusi --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['discussion_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Diskusi selesai">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum diskusi">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Post Test --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['posttest_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Post test selesai">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum post test">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Evaluasi --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['evaluation_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Evaluasi terkirim">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum evaluasi">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Tugas --}}
                                <td class="px-3 py-4 text-center">
                                    @if ($item['assignment_done'])
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-900 bg-emerald-300 text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]" title="Tugas selesai dikumpulkan">
                                            ✓
                                        </span>
                                    @else
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-slate-100 text-slate-400" title="Belum tugas">
                                            -
                                        </span>
                                    @endif
                                </td>

                                {{-- Progres % --}}
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2.5">
                                        <div class="h-2.5 w-20 overflow-hidden rounded-full border border-slate-900 bg-slate-100">
                                            <div class="h-full rounded-full {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="font-black text-xs {{ $pct >= 100 ? 'text-emerald-700' : 'text-slate-900' }}">
                                            {{ $pct }}%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-sm font-bold text-slate-400">
                                    Belum ada peserta yang terdaftar di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</div>
</x-layouts.app>

