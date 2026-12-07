<x-layouts.app>
    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Hero Banner Claymorphic Blue -->
            <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-emerald-300/30"></div>

                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="check-circle" class="size-3.5" />
                            <span>Manajemen Presensi</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Presensi Seluruh Kelas</h1>
                        <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">Pantau dan kelola seluruh jadwal presensi serta riwayat kehadiran peserta di semua kelas.</p>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('admin.absensi.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-5 py-3 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="plus" class="size-4 text-slate-950" />
                            <span>Buat Sesi Baru</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Metric Cards Claymorphic -->
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Sesi Presensi</span>
                        <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="calendar" class="size-4 text-slate-900" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ $attendanceSessions->total() }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Sesi terdaftar di sistem</span>
                </div>

                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Kelas</span>
                        <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="book-open" class="size-4 text-slate-900" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalClasses }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Kelas yang aktif & terdaftar</span>
                </div>

                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Halaman Aktif</span>
                        <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-200 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="document-text" class="size-4 text-slate-900" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ $attendanceSessions->currentPage() }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Navigasi pagination</span>
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table Card Claymorphic -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
                <div class="border-b-2 border-slate-900 bg-slate-50 px-6 py-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Daftar Sesi Presensi Terbaru</h2>
                        <p class="text-xs font-bold text-slate-500">Seluruh riwayat sesi presensi kelas pelatihan</p>
                    </div>
                    <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        {{ $attendanceSessions->count() }} Data di Halaman Ini
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y-2 divide-slate-900">
                        <thead class="bg-blue-50/60">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-700">Kelas & Program</th>
                                <th class="px-6 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-700">Pertemuan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-700">Waktu & Batas</th>
                                <th class="px-6 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-700">Status</th>
                                <th class="px-6 py-3.5 text-right text-xs font-black uppercase tracking-wider text-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-100 bg-white">
                            @forelse ($attendanceSessions as $session)
                                <tr class="hover:bg-sky-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-black text-slate-900">{{ $session->kelas->nama ?? '-' }}</div>
                                        <div class="text-xs font-bold text-blue-700">{{ $session->kelas->program->nama ?? 'Balatkop UKM' }}</div>
                                        <x-creator-badge :creator="$session->creator" class="mt-1" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-0.5 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                            Pertemuan ke-{{ $session->pertemuan }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-xs font-bold text-slate-700">
                                        <div>Mulai: {{ \Illuminate\Support\Carbon::parse($session->mulai)->format('d M Y, H:i') }}</div>
                                        <div class="text-rose-600">Batas: {{ \Illuminate\Support\Carbon::parse($session->deadline)->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full border-2 border-slate-900 px-3 py-0.5 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $session->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($session->status === 'draft' ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.absensi.show', $session) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                                <flux:icon name="eye" class="size-3.5" />
                                                <span>Detail</span>
                                            </a>
                                            <form action="{{ route('admin.absensi.destroy', $session) }}" method="POST" onsubmit="return confirm('Hapus sesi presensi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-3 py-1.5 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                                    <flux:icon name="trash" class="size-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm font-bold text-slate-500">
                                        <div class="mx-auto flex size-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-slate-100 shadow-[2px_2px_0px_0px_#0f172a]">
                                            <flux:icon name="check-circle" class="size-6 text-slate-500" />
                                        </div>
                                        <p class="mt-3">Belum ada sesi presensi yang dibuat.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t-2 border-slate-900 bg-slate-50 px-6 py-4">
                    {{ $attendanceSessions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
