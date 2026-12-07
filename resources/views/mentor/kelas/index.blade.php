<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Kelas Saya') }}
        </h2>
    </x-slot>

    <div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Hero Banner -->
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="space-y-2">
                    <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                        Panel Pengajar
                    </span>
                    <h3 class="text-3xl font-black text-white">Kelola Kelas Anda</h3>
                    <p class="max-w-2xl text-xs sm:text-sm font-medium text-blue-100">Pantau materi, tugas, kehadiran, serta peserta di kelas yang Anda tangani sebagai mentor.</p>
                </div>
            </div>

            <!-- Grid Kelas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($myClasses as $kelas)
                    @php
                        $patterns = [
                            'bg-gradient-to-br from-indigo-500 to-blue-600',
                            'bg-gradient-to-br from-emerald-400 to-teal-600',
                            'bg-gradient-to-br from-sky-400 to-blue-600',
                            'bg-gradient-to-br from-amber-400 to-orange-500',
                            'bg-gradient-to-br from-purple-500 to-indigo-600'
                        ];
                        $bgClass = $patterns[$loop->index % count($patterns)];
                    @endphp
                    <article class="flex flex-col h-full rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
                        <!-- Top Banner -->
                        <div class="relative h-32 w-full {{ $bgClass }} p-4 flex items-start justify-between border-b-2 border-slate-900">
                            <span class="rounded-full border-2 border-slate-900 bg-white/95 px-3 py-0.5 text-[11px] font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                {{ ucfirst($kelas->status) }}
                            </span>
                            <div class="h-9 w-9 rounded-xl border-2 border-slate-900 bg-white/30 backdrop-blur-xs flex items-center justify-center text-white font-bold">
                                <flux:icon name="academic-cap" class="size-4" />
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="flex flex-1 flex-col p-5">
                            <h4 class="mb-2 text-base font-black leading-snug text-slate-900 line-clamp-2">
                                {{ $kelas->nama }}
                            </h4>

                            <div class="space-y-1.5 mb-4 text-xs font-semibold text-slate-500">
                                <p class="flex items-center gap-1.5 truncate">
                                    <flux:icon name="briefcase" class="size-3.5 text-blue-600" />
                                    <span>{{ $kelas->program->nama ?? 'Program Pelatihan' }}</span>
                                </p>
                                <p class="flex items-center gap-1.5">
                                    <flux:icon name="users" class="size-3.5 text-emerald-600" />
                                    <span>{{ $kelas->enrollments->count() }} Peserta / {{ $kelas->kapasitas }} Kapasitas</span>
                                </p>
                            </div>

                            <div class="mt-auto pt-3 border-t-2 border-slate-100 flex items-center justify-between">
                                <span class="rounded-full border border-slate-900 bg-slate-100 px-2.5 py-0.5 text-[10px] font-black text-slate-800">
                                    {{ $kelas->jadwal_hari ?? 'Jadwal Fleksibel' }}
                                </span>
                                <a href="{{ route('mentor.kelas.show', $kelas->id) }}" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 text-white text-xs font-black px-4 py-2 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                    Kelola Kelas &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border-2 border-dashed border-slate-300 bg-white p-12 text-center text-sm font-bold text-slate-500">
                        Belum ada kelas yang Anda ampu saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
