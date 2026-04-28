<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Kelas') }}
        </h2>
    </x-slot>

    <div class="h-full bg-slate-50 py-8 sm:py-10" x-data="{ refreshTimer: null }" x-init="refreshTimer = setInterval(() => window.location.reload(), 20000)">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-none border border-sky-700 bg-linear-to-r from-sky-700 via-sky-700 to-sky-600 px-6 py-8 text-white shadow-lg shadow-sky-300/20 sm:px-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl space-y-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-sky-200/80">Kelas Aktif</p>
                        <div class="space-y-2">
                            <h3 class="text-3xl font-bold sm:text-4xl">{{ $kelas->nama }}</h3>
                            <p class="max-w-2xl text-sm leading-6 text-sky-100/90">{{ $kelas->deskripsi }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-sky-100/90">
                            <span class="rounded-none border border-sky-200/30 bg-white/10 px-3 py-1">Mentor: {{ $kelas->mentor->name }}</span>
                            <span class="rounded-none border border-sky-200/30 bg-white/10 px-3 py-1">Program: {{ $kelas->program?->nama ?? '-' }}</span>
                            <span class="rounded-none border border-sky-200/30 bg-white/10 px-3 py-1">Peserta: {{ $kelas->peserta_terdaftar }}</span>
                            @if ($kelas->jadwal_hari_label || $kelas->jadwal_jam_label)
                                <span class="rounded-none border border-sky-200/30 bg-white/10 px-3 py-1">Jadwal: {{ $kelas->jadwal_hari_label ?? '-' }}{{ $kelas->jadwal_jam_label ? ' · '.$kelas->jadwal_jam_label : '' }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-3 lg:w-auto lg:grid-cols-1 xl:grid-cols-3">
                        <div class="rounded-none border border-white/15 bg-white/10 p-4 text-center backdrop-blur">
                            <p class="text-2xl font-bold">{{ $materiPembelajaran->count() }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.18em] text-sky-100/80">Materi</p>
                        </div>
                        <div class="rounded-none border border-white/15 bg-white/10 p-4 text-center backdrop-blur">
                            <p class="text-2xl font-bold">{{ $diskusiKelas->count() }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.18em] text-sky-100/80">Diskusi</p>
                        </div>
                        <div class="rounded-none border border-white/15 bg-white/10 p-4 text-center backdrop-blur">
                            <p class="text-2xl font-bold">{{ $kelas->tugas->count() }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.18em] text-sky-100/80">Tugas</p>
                        </div>
                    </div>
                </div>
            </section>

            @if (session('status'))
                <div class="rounded-none border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (! ($materialAccess['can_access'] ?? true))
                <div class="rounded-none border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="font-semibold">Akses materi masih terkunci</p>
                    <p class="mt-1">{{ $materialAccess['reason'] ?? 'Silakan lakukan presensi terlebih dahulu.' }}</p>
                    <a href="#presensi" class="mt-3 inline-flex items-center rounded-none bg-amber-600 px-3 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-amber-700">Buka Presensi</a>
                </div>
            @endif

            <section class="space-y-4">
                <details id="presensi" class="group overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Presensi</p>
                            <h2 class="text-lg font-semibold text-slate-900">Login Presensi / Meeting Date</h2>
                            <p class="text-sm text-slate-500">Klik hadir pada tanggal pertemuan yang tersedia.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">{{ $attendanceSessions->count() }}</span>
                    </summary>
                    <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                        @if ($attendanceSessions->isEmpty())
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-sm text-slate-500">Belum ada sesi presensi untuk kelas ini.</div>
                        @else
                            <div class="space-y-3">
                                @foreach ($attendanceSessions as $session)
                                    @php
                                        $record = $session->details->first();
                                    @endphp
                                    <article class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition hover:border-slate-300 hover:bg-white">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                            <div class="space-y-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-sky-700 ring-1 ring-sky-100">Pertemuan {{ $session->pertemuan }}</span>
                                                    <span class="text-sm text-slate-500">{{ $session->mulai?->format('d M Y H:i') ?? '-' }}</span>
                                                </div>
                                                <p class="text-sm text-slate-600">{{ $record?->submitted_at ? 'Presensi tersimpan untuk sesi ini.' : 'Belum melakukan presensi pada sesi ini.' }}</p>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                @if ($record?->submitted_at)
                                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">Sudah Hadir</span>
                                                @else
                                                    <form method="POST" action="{{ route('peserta.absensi.store') }}">
                                                        @csrf
                                                        <input type="hidden" name="absensi_id" value="{{ $session->id }}">
                                                        <button type="submit" class="inline-flex items-center rounded-full bg-slate-950 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white shadow-sm transition hover:bg-slate-800">
                                                            Saya Hadir
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>

                <details class="group overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Materi</p>
                            <h2 class="text-lg font-semibold text-slate-900">Materi Pembelajaran</h2>
                            <p class="text-sm text-slate-500">Ringkasan materi dibuat lebih singkat dan rapi.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 ring-1 ring-sky-100">{{ $materiPembelajaran->count() }}</span>
                    </summary>
                    <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                        @if ($materiPembelajaran->isEmpty())
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-sm text-slate-500">Belum ada materi yang dibagikan.</div>
                        @else
                            <div class="space-y-3">
                                @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                                    <article class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition hover:border-slate-300 hover:bg-white">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="space-y-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-sky-700 ring-1 ring-sky-100">Pertemuan {{ $materi->pertemuan }}</span>
                                                    <span class="text-sm text-slate-500">{{ $materi->created_at?->format('d M Y H:i') ?? '-' }}</span>
                                                </div>
                                                <h3 class="text-base font-semibold text-slate-900">{{ $materi->judul }}</h3>
                                                <p class="text-sm leading-6 text-slate-600">{{ $materi->isi }}</p>
                                            </div>
                                            @if ($materi->file)
                                                <a href="{{ asset('storage/'.$materi->file) }}" target="_blank" class="inline-flex h-fit items-center rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">Buka File</a>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>

                <details class="group overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Diskusi</p>
                            <h2 class="text-lg font-semibold text-slate-900">Diskusi Kelas</h2>
                            <p class="text-sm text-slate-500">Percakapan kelas tetap tampil sederhana dan mudah dipindai.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-100">{{ $diskusiKelas->count() }}</span>
                    </summary>
                    <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                        @if ($diskusiKelas->isEmpty())
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-sm text-slate-500">Belum ada diskusi di kelas ini.</div>
                        @else
                            <div class="space-y-3">
                                @foreach ($diskusiKelas as $diskusi)
                                    <article class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition hover:border-slate-300 hover:bg-white">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h3 class="text-base font-semibold text-slate-900">{{ str_replace('Diskusi: ', '', $diskusi->judul) }}</h3>
                                                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $diskusi->deskripsi }}</p>
                                            </div>
                                            <span class="rounded-full bg-slate-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600 ring-1 ring-slate-100">{{ $diskusi->created_at?->format('d M Y') ?? '-' }}</span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>

                <details class="group overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Tugas</p>
                            <h2 class="text-lg font-semibold text-slate-900">Pengumpulan Tugas</h2>
                            <p class="text-sm text-slate-500">Status tugas dibuat lebih ringkas dan fokus.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-100">{{ $kelas->tugas->count() }}</span>
                    </summary>
                    <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                        @if ($kelas->tugas->isEmpty())
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-sm text-slate-500">Belum ada tugas di kelas ini.</div>
                        @else
                            <div class="space-y-3">
                                @foreach ($kelas->tugas as $tugas)
                                    @php $submission = $tugas->submissions->first(); @endphp
                                    <article class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition hover:border-slate-300 hover:bg-white">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                            <div>
                                                <h3 class="text-base font-semibold text-slate-900">{{ $tugas->judul }}</h3>
                                                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $tugas->deskripsi }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                                            <span class="inline-flex items-center rounded-full bg-white px-3 py-1 ring-1 ring-slate-100">Deadline: {{ $tugas->deadline?->format('d M Y H:i') ?? '-' }}</span>
                                            @if ($submission)
                                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 font-semibold text-emerald-700 ring-1 ring-emerald-100">Sudah dikumpulkan</span>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>

                <details class="group rounded-none border border-slate-200 bg-white shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Quiz</p>
                            <h2 class="mt-1 text-lg font-semibold text-slate-900">Quiz Kelas</h2>
                        </div>
                        <span class="rounded-none bg-violet-100 px-2 py-1 text-xs font-semibold text-violet-700">{{ $kelas->quizzes->count() }}</span>
                    </summary>
                    <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                        @if ($kelas->quizzes->isEmpty())
                            <div class="rounded-none border border-dashed border-slate-300 bg-slate-50 p-5 text-sm text-slate-500">Belum ada quiz di kelas ini.</div>
                        @else
                            <div class="space-y-3">
                                @foreach ($kelas->quizzes as $quiz)
                                    <article class="rounded-none border border-slate-200 bg-slate-50 p-4">
                                        <h3 class="text-base font-semibold text-slate-900">{{ $quiz->judul }}</h3>
                                        <p class="mt-1 text-sm text-slate-600">{{ $quiz->deskripsi }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </details>
            </section>
        </div>
    </div>
</x-layouts.app>
