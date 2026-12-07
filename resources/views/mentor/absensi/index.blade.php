<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                            Presensi Mengajar
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Daftar Sesi Presensi</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">Pantau jadwal presensi, kehadiran peserta, dan verifikasi status kehadiran kelas Anda.</p>
                    </div>

                    <a href="{{ route('mentor.absensi.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        <flux:icon name="plus" class="size-4" />
                        <span>Buat Sesi Baru</span>
                    </a>
                </div>
            </section>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-4 font-black text-emerald-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="check-circle" class="size-5 shrink-0 text-emerald-700" />
                    <p class="text-xs sm:text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <!-- 3 Stat Badges -->
            <section class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Total Sesi</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="calendar-days" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-1.5 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $attendanceSessions->total() }}</p>
                </article>
                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Kelas Binaan</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="academic-cap" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-1.5 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $myClasses->count() }}</p>
                </article>
                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-500">Sesi Aktif</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="check-badge" class="size-4" />
                        </span>
                    </div>
                    <p class="mt-1.5 text-3xl font-black tracking-tight text-emerald-600 tabular-nums">
                        {{ $attendanceSessions->where('status', 'aktif')->count() }}
                    </p>
                </article>
            </section>

            <!-- Table Sesi Presensi -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Daftar Sesi Presensi Mengajar</h2>
                        <p class="text-xs font-bold text-slate-500">Klik 'Detail' untuk melihat kehadiran peserta atau 'Edit' untuk menyesuaikan parameter sesi.</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                    <table class="min-w-full divide-y-2 divide-slate-900">
                        <thead class="bg-sky-200">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wide text-slate-900">Kelas Pelatihan</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wide text-slate-900">Pertemuan</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wide text-slate-900">Jadwal & Deadline</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wide text-slate-900">Status</th>
                                <th class="px-5 py-3.5 text-right text-xs font-black uppercase tracking-wide text-slate-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-100 bg-white">
                            @forelse ($attendanceSessions as $session)
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-black text-slate-900">{{ $session->kelas->nama ?? '-' }}</p>
                                        <p class="text-xs font-bold text-slate-500">{{ $session->deskripsi ?: 'Tidak ada catatan topik' }}</p>
                                        <x-creator-badge :creator="$session->creator" class="mt-1" />
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-xl border-2 border-slate-900 bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-800 shadow-[1px_1px_0px_0px_#0f172a]">
                                            Pertemuan {{ $session->pertemuan }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs font-bold text-slate-700">
                                        <div class="flex items-center gap-1.5">
                                            <flux:icon name="clock" class="size-3.5 text-slate-500" />
                                            <span>Deadline: <strong class="text-rose-600">{{ $session->deadline ?? '-' }} WIB</strong></span>
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            {{ $session->mulai ? $session->mulai->format('d M Y') : '-' }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full border-2 border-slate-900 px-3 py-1 text-[10px] font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $session->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($session->status === 'draft' ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('mentor.absensi.show', $session) }}" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 text-white text-xs font-black px-3.5 py-1.5 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition">
                                                Detail
                                            </a>
                                            <a href="{{ route('mentor.absensi.edit', $session) }}" class="rounded-xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 text-slate-950 text-xs font-black px-3.5 py-1.5 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm font-bold text-slate-400">
                                        Belum ada sesi presensi yang dibuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($attendanceSessions->hasPages())
                    <div class="mt-5">
                        {{ $attendanceSessions->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
