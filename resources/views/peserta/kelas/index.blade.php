<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Kelas Saya') }}
        </h2>
    </x-slot>

    <div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <!-- Hero Banner Claymorphic -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 px-6 py-7 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="space-y-2 relative z-10">
                    <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase tracking-wider text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                        Ruang Belajar
                    </span>
                    <h3 class="text-3xl font-black text-white">Daftar Kelas yang Diikuti</h3>
                    <p class="max-w-2xl text-xs sm:text-sm font-medium text-blue-100">Lihat semua kelas aktif Anda, cek mentor pembimbing, status keikutsertaan, dan akses materi digital.</p>
                </div>
            </section>

            @if (session('status'))
                <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Join Kelas Playful Card -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <span class="inline-block rounded-full border border-slate-900 bg-amber-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-900">
                            Akses Cepat
                        </span>
                        <h2 class="mt-1 text-xl sm:text-2xl font-black text-slate-900">Masukkan Kode Kelas</h2>
                        <p class="text-xs sm:text-sm font-medium text-slate-600">Gunakan kode kelas dari admin atau mentor untuk bergabung ke kelas baru.</p>
                    </div>

                    <form method="POST" action="{{ route('peserta.kelas.join') }}" class="w-full lg:max-w-md">
                        @csrf
                        <div class="grid gap-2.5 sm:grid-cols-[1fr_auto]">
                            <input name="kode_kelas" value="{{ old('kode_kelas') }}" placeholder="Contoh: AB12CD34" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold uppercase text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                            <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-6 py-2.5 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                Join Kelas
                            </button>
                        </div>
                    </form>
                </div>

                @error('kode_kelas')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </section>

            <!-- Akses Cepat Grid -->
            <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('peserta.absensi.index') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-white p-4 text-xs sm:text-sm font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-emerald-50 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] transition-all">
                    <span>Konfirmasi Kehadiran</span>
                    <span class="text-emerald-600">&rarr;</span>
                </a>
                <a href="{{ route('peserta.kelas.index') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-white p-4 text-xs sm:text-sm font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-50 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] transition-all">
                    <span>Cari Kelas Baru</span>
                    <span class="text-blue-600">&rarr;</span>
                </a>
                <a href="{{ route('peserta.progress') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-white p-4 text-xs sm:text-sm font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-indigo-50 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] transition-all">
                    <span>Progress Belajar</span>
                    <span class="text-indigo-600">&rarr;</span>
                </a>
                <a href="{{ route('peserta.pengumuman.index') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-white p-4 text-xs sm:text-sm font-bold text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-amber-50 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[5px_5px_0px_0px_#0f172a] transition-all">
                    <span>Semua Pengumuman</span>
                    <span class="text-amber-600">&rarr;</span>
                </a>
            </section>

            <!-- Kelas yang Diikuti Grid -->
            <section class="grid grid-cols-1 gap-6 items-stretch md:grid-cols-2 xl:grid-cols-3">
                @if ($enrolledClasses->count() > 0)
                    @foreach ($enrolledClasses as $enrollment)
                    @php
                        $patterns = [
                            'bg-gradient-to-br from-blue-500 to-indigo-600',
                            'bg-gradient-to-br from-emerald-400 to-teal-600',
                            'bg-gradient-to-br from-sky-400 to-blue-600',
                            'bg-gradient-to-br from-purple-500 to-indigo-600',
                            'bg-gradient-to-br from-amber-400 to-orange-500'
                        ];
                        $bgClass = $patterns[$loop->index % count($patterns)];
                    @endphp
                    <article class="flex flex-col h-full rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
                        <!-- Top Image Area -->
                        <div class="relative h-32 w-full {{ $bgClass }} p-4 flex items-start justify-between border-b-2 border-slate-900">
                            <span class="rounded-full border-2 border-slate-900 bg-white/95 px-3 py-0.5 text-[11px] font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                {{ ucfirst($enrollment->status ?? 'Aktif') }}
                            </span>
                            <div class="h-9 w-9 rounded-xl border-2 border-slate-900 bg-white/30 backdrop-blur-xs flex items-center justify-center text-white font-bold">
                                <flux:icon name="book-open" class="size-4" />
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="flex flex-1 flex-col p-5">
                            <h4 class="mb-2 text-base font-black leading-snug text-slate-900 line-clamp-2">
                                {{ $enrollment->kelas->nama }}
                            </h4>

                            <p class="mb-4 text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                                <flux:icon name="briefcase" class="size-3.5 text-blue-600" />
                                <span class="truncate">{{ $enrollment->kelas->program->nama ?? 'Pendidikan Balatkop UKM' }}</span>
                            </p>

                            <div class="mt-auto space-y-3 pt-3 border-t-2 border-slate-100">
                                @php
                                    $progressSummary = ($progressByKelasId ?? collect())->get($enrollment->kelas_id);
                                    $percent = $progressSummary['percentage'] ?? 0;
                                    $completedStages = $progressSummary['completed_stages'] ?? 0;
                                    $totalStages = $progressSummary['total_stages'] ?? 0;
                                    $barColor = $percent >= 100 ? 'bg-emerald-500' : 'bg-blue-600';
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs font-bold text-slate-800 mb-1">
                                        <span>Progres Materi</span>
                                        <span class="text-blue-700">
                                            {{ $percent }}% Selesai
                                            @if ($totalStages > 0)
                                                <span class="text-slate-500 font-semibold">({{ $completedStages }}/{{ $totalStages }} tahap)</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div
                                        class="h-3.5 w-full rounded-full border-2 border-slate-900 bg-slate-100 p-0.5 overflow-hidden"
                                        role="progressbar"
                                        aria-valuenow="{{ $percent }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-label="Progres kelas {{ $enrollment->kelas->nama }}"
                                    >
                                        <div class="h-full rounded-full {{ $barColor }} transition-all duration-500" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>

                                <a href="{{ route('peserta.kelas.show', $enrollment->kelas) }}" class="flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                    <span>Masuk Ruang Kelas</span>
                                    <flux:icon name="arrow-right" class="size-3" />
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                @else
                    <div class="rounded-3xl border-2 border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2 xl:col-span-3">
                        <p class="text-sm font-bold text-slate-600">Anda belum terdaftar di kelas manapun.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
