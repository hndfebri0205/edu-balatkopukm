<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                Manajemen Presensi Admin
                            </span>
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                {{ $absensi->kelas->nama ?? '-' }}
                            </span>
                            <x-creator-badge :creator="$absensi->creator" />
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Detail Sesi Presensi Pertemuan {{ $absensi->pertemuan }}</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                            Pantau jadwal pelaksanaan, rekap kehadiran, dan verifikasi presensi peserta kelas secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <a href="{{ route('admin.absensi.edit', $absensi) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-4 py-2 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-all cursor-pointer">
                            <flux:icon name="pencil-square" class="size-4" aria-hidden="true" />
                            <span>Edit Sesi &amp; Kelola</span>
                        </a>
                        <a href="{{ route('admin.absensi.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-2 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-all cursor-pointer">
                            <flux:icon name="arrow-left" class="size-4" aria-hidden="true" />
                            <span>Kembali ke Daftar</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-center gap-3 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-4 font-black text-emerald-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="check-circle" class="size-5 shrink-0 text-emerald-700" aria-hidden="true" />
                    <p class="text-xs sm:text-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="flex items-center gap-3 rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 font-black text-rose-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="exclamation-circle" class="size-5 shrink-0 text-rose-700" aria-hidden="true" />
                    <p class="text-xs sm:text-sm">{{ session('error') }}</p>
                </div>
            @endif

            {{-- 4 Stat Cards --}}
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-600">Pertemuan</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="calendar" class="size-4" aria-hidden="true" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950">Ke-{{ $absensi->pertemuan }}</p>
                    <p class="mt-1 text-[11px] font-bold text-slate-600">Kelas: {{ Str::limit($absensi->kelas->nama ?? '-', 24) }}</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-600">Total Peserta</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="users" class="size-4" aria-hidden="true" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950 tabular-nums">{{ $totalEnrolled }}</p>
                    <p class="mt-1 text-[11px] font-bold text-slate-600">Peserta terdaftar di kelas</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-600">Sudah Absen</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="clock" class="size-4" aria-hidden="true" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-amber-700 tabular-nums">{{ $totalSubmitted }}</p>
                    <p class="mt-1 text-[11px] font-bold text-slate-600">Dari {{ $totalEnrolled }} peserta</p>
                </article>

                <article class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-600">Disetujui</p>
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-emerald-200 text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="check-badge" class="size-4" aria-hidden="true" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tracking-tight text-emerald-700 tabular-nums">{{ $totalApproved }}</p>
                    <p class="mt-1 text-[11px] font-bold text-slate-600">Status terkonfirmasi hadir</p>
                </article>
            </section>

            {{-- Detail Session Info Card --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b-2 border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-100 text-blue-700 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="information-circle" class="size-5" aria-hidden="true" />
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-slate-900">Informasi Jadwal Presensi</h2>
                            <p class="text-xs font-bold text-slate-600">Waktu pelaksanaan dan batas pengisian presensi oleh peserta</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 px-3 py-1 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $absensi->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($absensi->status === 'selesai' ? 'bg-sky-200 text-slate-950' : 'bg-slate-200 text-slate-900') }}">
                        <span class="h-2 w-2 rounded-full {{ $absensi->status === 'aktif' ? 'bg-emerald-700 animate-pulse' : 'bg-slate-600' }}"></span>
                        Status: {{ ucfirst($absensi->status) }}
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                        <p class="text-[11px] font-black uppercase text-slate-600">Waktu Mulai</p>
                        <p class="mt-1 text-sm font-black text-slate-900">{{ $absensi->mulai ? $absensi->mulai->format('d M Y, H:i') . ' WIB' : '-' }}</p>
                    </div>

                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                        <p class="text-[11px] font-black uppercase text-slate-600">Waktu Selesai</p>
                        <p class="mt-1 text-sm font-black text-slate-900">{{ $absensi->selesai ? $absensi->selesai->format('d M Y, H:i') . ' WIB' : '-' }}</p>
                    </div>

                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                        <p class="text-[11px] font-black uppercase text-slate-600">Deadline Presensi</p>
                        <p class="mt-1 text-sm font-black text-rose-700">{{ $absensi->deadline ? substr((string) $absensi->deadline, 0, 5) . ' WIB' : '-' }}</p>
                    </div>

                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                        <p class="text-[11px] font-black uppercase text-slate-600">Deskripsi / Catatan</p>
                        <p class="mt-1 text-sm font-bold text-slate-800 truncate" title="{{ $absensi->deskripsi }}">{{ $absensi->deskripsi ?: 'Tidak ada catatan tambahan' }}</p>
                    </div>
                </div>
            </section>

            {{-- Rekap Kehadiran Table --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Data Rekap Kehadiran Peserta</h2>
                        <p class="text-xs font-bold text-slate-600">Menampilkan {{ $details->count() }} dari total {{ $details->total() }} peserta terdaftar untuk {{ $absensi->kelas->nama ?? '-' }}.</p>
                    </div>

                    <a href="{{ route('admin.absensi.edit', $absensi) }}" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-3.5 py-2 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition cursor-pointer shrink-0">
                        <flux:icon name="cog-6-tooth" class="size-3.5" aria-hidden="true" />
                        <span>Buka Pengaturan Kehadiran Lengkap</span>
                    </a>
                </div>

                <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                    <table class="min-w-full divide-y-2 divide-slate-900">
                        <thead class="bg-sky-200">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">No.</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Peserta</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Status Kehadiran</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Waktu Submit</th>
                                <th class="px-5 py-3.5 text-right text-xs font-black uppercase tracking-wider text-slate-900">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-100 bg-white">
                            @forelse ($details as $detail)
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="px-5 py-4 text-xs font-black text-slate-600">
                                        {{ ($details->currentPage() - 1) * $details->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-100 font-black text-blue-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] text-xs">
                                                {{ $detail->peserta ? $detail->peserta->initials() : '?' }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-black text-slate-900 truncate">{{ $detail->peserta?->name ?? '-' }}</p>
                                                <p class="text-xs font-bold text-slate-600 truncate">{{ $detail->peserta?->email ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if ($detail->submitted_at)
                                            @if ($detail->status === 'approved')
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-200 px-3 py-1 text-[11px] font-black uppercase text-emerald-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>
                                                    Disetujui
                                                </span>
                                            @elseif ($detail->status === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3 py-1 text-[11px] font-black uppercase text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-700"></span>
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-1 text-[11px] font-black uppercase text-amber-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-700 animate-pulse"></span>
                                                    Menunggu
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-1 text-[11px] font-black uppercase text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                                Belum Absen
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs font-bold text-slate-700">
                                        @if ($detail->submitted_at)
                                            <div class="flex items-center gap-1.5 text-slate-900">
                                                <flux:icon name="clock" class="size-3.5 text-blue-600" aria-hidden="true" />
                                                <span>{{ $detail->submitted_at->format('d M Y, H:i') }}</span>
                                            </div>
                                        @else
                                            <span class="text-slate-500 font-bold">-</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                            @if ($detail->status !== 'approved')
                                                <form method="POST" action="{{ route('admin.absensi.approve', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer" title="Setujui Hadir">
                                                        ✓ Hadir
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($detail->status !== 'rejected')
                                                <form method="POST" action="{{ route('admin.absensi.reject', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-2.5 py-1 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer" title="Tolak Presensi">
                                                        ✕ Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            @if (! $absensi->isOpen() && ! $detail->submitted_at && ! $detail->is_unlocked)
                                                <form method="POST" action="{{ route('admin.absensi.unlock', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer" title="Buka Kunci Presensi">
                                                        🔓 Unlock
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm font-bold text-slate-600">
                                        Tidak ada data peserta terdaftar pada kelas ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($details->hasPages())
                    <div class="mt-5">
                        {{ $details->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
