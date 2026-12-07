<x-layouts.app>
<div class="min-h-full bg-[#F0F5FF]">
    <div class="space-y-6 p-4 sm:p-6 lg:p-8">

        {{-- Hero Banner --}}
        <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                        Mentor · Monitoring
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Monitoring Progress Belajar</h1>
                    <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                        Pantau ketuntasan modul, aktivitas belajar, dan tingkat penyelesaian peserta pada setiap kelas binaan Anda.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('mentor.kelas.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="book-open" class="size-4" />
                        <span>Kelola Kelas</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- 3 Metric Summary Cards --}}
        <section class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-500">Kelas Dikelola</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="academic-cap" class="size-4" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalClasses }}</p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Total kelas binaan Anda</p>
            </article>

            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-500">Total Peserta Binaan</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="users" class="size-4" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalStudents }}</p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Peserta terdaftar aktif</p>
            </article>

            <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-500">Rata-rata Progress</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="chart-bar" class="size-4" />
                    </span>
                </div>
                @php
                    $overallAvg = $classProgressData->count() > 0 ? round($classProgressData->avg('avg_progress')) : 0;
                @endphp
                <p class="mt-2 text-3xl font-black tracking-tight text-emerald-600 tabular-nums">{{ $overallAvg }}%</p>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Rata-rata ketuntasan materi</p>
            </article>
        </section>

        {{-- Grid Kelas Monitoring --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900">Progres Pembelajaran Per Kelas</h2>
                    <p class="text-xs font-bold text-slate-500">Klik 'Lihat Detail Peserta' untuk memantau progress individual tiap peserta.</p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($classProgressData as $item)
                    @php
                        $kelas = $item['kelas'];
                        $avg = $item['avg_progress'];
                        $total = $item['total_peserta'];
                        $completed = $item['completed_count'];
                    @endphp
                    <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <span class="inline-block rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                                    {{ $kelas->program?->nama ?? 'Program UKM' }}
                                </span>
                                <h3 class="mt-2 text-lg font-black text-slate-900 truncate">{{ $kelas->nama }}</h3>
                                <p class="text-xs font-bold text-slate-500">Kode: {{ $kelas->kode_kelas }}</p>
                            </div>
                            <span class="inline-flex rounded-full border-2 border-slate-900 px-3 py-1 text-[10px] font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $kelas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : 'bg-slate-200 text-slate-800' }}">
                                {{ ucfirst($kelas->status) }}
                            </span>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="mt-5 space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-slate-600">Ketuntasan Rata-rata</span>
                                <span class="font-black text-blue-700">{{ $avg }}%</span>
                            </div>
                            <div class="h-4 w-full overflow-hidden rounded-full border-2 border-slate-900 bg-slate-100 p-0.5">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-all duration-500" style="width: {{ $avg }}%"></div>
                            </div>
                        </div>

                        {{-- Stats Chips --}}
                        <div class="mt-5 flex items-center justify-between border-t-2 border-slate-100 pt-4 text-xs font-bold text-slate-600">
                            <div class="flex items-center gap-3">
                                <span class="flex items-center gap-1.5">
                                    <flux:icon name="users" class="size-3.5 text-slate-500" />
                                    <span>{{ $total }} Peserta</span>
                                </span>
                                <span class="flex items-center gap-1.5 text-emerald-700">
                                    <flux:icon name="check-badge" class="size-3.5" />
                                    <span>{{ $completed }} Tuntas</span>
                                </span>
                            </div>

                            <a href="{{ route('mentor.monitoring.show', $kelas) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-3.5 py-1.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                <span>Detail Peserta</span>
                                <flux:icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded-3xl border-2 border-dashed border-slate-300 bg-white p-10 text-center">
                        <flux:icon name="academic-cap" class="mx-auto size-12 text-slate-300 mb-2" />
                        <h4 class="text-base font-black text-slate-700">Belum Ada Kelas Binaan</h4>
                        <p class="text-xs font-bold text-slate-500">Anda belum memiliki kelas yang ditugaskan untuk dimentori.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</div>
</x-layouts.app>

