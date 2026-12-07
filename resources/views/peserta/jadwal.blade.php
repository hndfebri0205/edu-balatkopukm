<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Jadwal Kelas') }}
        </h2>
    </x-slot>

    @php
        $scheduleDays = [
            'semua' => 'Semua Hari',
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu',
        ];

        $selectedDay = request('hari', 'semua');
        $selectedDayLabel = $scheduleDays[$selectedDay] ?? $scheduleDays['semua'];

        $totalClasses = $enrolledClasses->count();
        $scheduledClasses = $enrolledClasses->filter(fn ($enrollment) => $enrollment->kelas->jadwal_hari_label || $enrollment->kelas->jadwal_jam_label);
        $unscheduledClasses = $totalClasses - $scheduledClasses->count();
        $visibleClasses = $selectedDay === 'semua'
            ? $enrolledClasses
            : $enrolledClasses->filter(fn ($enrollment) => $enrollment->kelas->jadwal_hari === $selectedDay);

        $classesByDay = $enrolledClasses
            ->filter(fn ($enrollment) => $enrollment->kelas->jadwal_hari)
            ->groupBy('kelas.jadwal_hari')
            ->map->count();
    @endphp

    <div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Hero Banner -->
            <section class="overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="space-y-3">
                    <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                        Jadwal Belajar
                    </span>
                    <h3 class="text-3xl sm:text-4xl font-black">Jadwal Kelas yang Diikuti</h3>
                    <p class="max-w-2xl text-xs sm:text-sm font-medium text-blue-100">Lihat jadwal hari dan jam kelas yang sudah diatur oleh instruktur Balatkop UKM.</p>

                    <div class="flex flex-wrap gap-2 text-xs font-bold text-slate-900 pt-2">
                        <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]">{{ $totalClasses }} Kelas</span>
                        <span class="rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]">{{ $scheduledClasses->count() }} Terjadwal</span>
                        <span class="rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-1 shadow-[1.5px_1.5px_0px_0px_#0f172a]">{{ $selectedDayLabel }}</span>
                    </div>
                </div>
            </section>

            <!-- Filter Hari -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-4">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-slate-400">Pilih Jadwal</span>
                        <h4 class="text-lg font-black text-slate-900">Filter Berdasarkan Hari</h4>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach ($scheduleDays as $key => $label)
                        <a href="{{ route('peserta.jadwal', ['hari' => $key]) }}"
                           class="rounded-2xl border-2 border-slate-900 px-4 py-2 text-xs sm:text-sm font-black transition-all shadow-[2px_2px_0px_0px_#0f172a] {{ $selectedDay === $key ? 'bg-blue-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-slate-50 text-slate-800 hover:bg-sky-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- Cards Kelas Terjadwal -->
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($visibleClasses as $enrollment)
                    <article class="flex flex-col rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                {{ $enrollment->kelas->jadwal_hari ? ucfirst($enrollment->kelas->jadwal_hari) : 'Fleksibel' }}
                            </span>
                            <span class="text-xs font-bold text-slate-500">
                                {{ $enrollment->kelas->jadwal_jam ?? '09:00 - 11:30' }}
                            </span>
                        </div>

                        <h4 class="text-base font-black text-slate-900 mb-1 leading-snug line-clamp-2">
                            {{ $enrollment->kelas->nama }}
                        </h4>
                        <p class="text-xs font-semibold text-slate-500 mb-4 truncate">
                            {{ $enrollment->kelas->program->nama ?? 'Program Pelatihan' }}
                        </p>

                        <div class="mt-auto pt-3 border-t-2 border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-600">
                                {{ $enrollment->kelas->mentor?->name ?? 'Mentor Balatkop' }}
                            </span>
                            <a href="{{ route('peserta.kelas.show', $enrollment->kelas) }}" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 text-white text-xs font-black px-3.5 py-1.5 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                Masuk &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border-2 border-dashed border-slate-300 bg-white p-10 text-center text-sm font-bold text-slate-500">
                        Tidak ada kelas yang dijadwalkan pada hari {{ $selectedDayLabel }}.
                    </div>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts.app>
