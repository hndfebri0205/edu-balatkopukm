<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Pengumuman') }}
        </h2>
    </x-slot>

    <div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Hero Banner -->
            <div class="overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="grid gap-5 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="space-y-2">
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]">
                            Informasi Resmi
                        </span>
                        <h3 class="text-3xl font-black text-white">Info Terbaru Untuk Anda</h3>
                        <p class="max-w-2xl text-xs sm:text-sm font-medium text-blue-100">Lihat semua pengumuman yang ditujukan ke peserta dan pengumuman umum untuk seluruh platform.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 lg:justify-end">
                        <a href="{{ route('peserta.kelas.index') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-white px-5 py-2.5 text-xs sm:text-sm font-black text-blue-700 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-50 transition">
                            <span>Kelas Saya</span>
                        </a>
                        <a href="{{ route('peserta.jadwal') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-300 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-200 transition">
                            <span>Jadwal</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
                <div class="space-y-6">
                    <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
                        <div class="flex items-center justify-between gap-4 mb-6">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Pemberitahuan</span>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900">Pengumuman Untuk Peserta</h3>
                            </div>
                            <span class="rounded-full border-2 border-slate-900 bg-sky-100 px-3 py-1 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                {{ $announcements->count() }} Informasi
                            </span>
                        </div>

                        <div class="space-y-4">
                            @forelse ($announcements as $announcement)
                                <article class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 shadow-[3px_3px_0px_0px_#0f172a] hover:bg-sky-50/60 transition">
                                    <div class="flex flex-col gap-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="rounded-full border-2 border-slate-900 bg-emerald-200 px-2.5 py-0.5 font-black uppercase text-[10px] text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                                Target: {{ ucfirst($announcement->target) }}
                                            </span>
                                            <span class="text-xs font-bold text-slate-400">
                                                {{ $announcement->published_at?->format('d M Y H:i') }}
                                            </span>
                                        </div>

                                        <div>
                                            <h4 class="text-base sm:text-lg font-black text-slate-900">{{ $announcement->judul }}</h4>
                                            <p class="mt-0.5 text-xs font-bold text-slate-500">
                                                Diumumkan oleh: {{ $announcement->creator?->name ?? 'Admin Balatkop' }}
                                            </p>
                                        </div>

                                        <p class="text-xs sm:text-sm font-medium text-slate-700 leading-relaxed whitespace-pre-line">{{ $announcement->isi }}</p>

                                        <x-announcement-attachment :announcement="$announcement" />
                                    </div>
                                </article>
                            @empty
                                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm font-bold text-slate-500">
                                    Belum ada pengumuman terbaru. Silakan periksa kembali nanti.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                        <h4 class="text-sm font-black uppercase tracking-wider text-slate-500 mb-3">Akses Cepat</h4>
                        <div class="grid gap-2.5">
                            <a href="{{ route('peserta.kelas.index') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-sky-100 px-4 py-3 text-xs sm:text-sm font-black text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-200 transition">
                                <span>Kelas Saya</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('peserta.jadwal') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-white transition">
                                <span>Jadwal</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('peserta.progress') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-white transition">
                                <span>Progress</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('peserta.testimonial.index') }}" class="flex items-center justify-between rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-3 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-white transition">
                                <span>Kirim Testimoni</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-3xl border-2 border-slate-900 bg-blue-900 p-6 text-white shadow-[4px_4px_0px_0px_#0f172a]">
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1px_1px_0px_0px_#0f172a] mb-2">
                            Catatan Penting
                        </span>
                        <p class="text-xs sm:text-sm leading-relaxed text-blue-100 font-medium">
                            Semua pengumuman di halaman ini adalah pengumuman resmi dari Balatkop UKM Jateng. Pastikan selalu mengecek jadwal kelas dan presensi.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    <x-announcement-modal />
</x-layouts.app>
