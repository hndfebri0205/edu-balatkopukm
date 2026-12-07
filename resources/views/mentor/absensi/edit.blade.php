<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                Mode Edit & Manajemen
                            </span>
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                {{ $absensi->kelas->nama ?? '-' }}
                            </span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Edit Sesi Presensi Ke-{{ $absensi->pertemuan }}</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                            Perbarui waktu pelaksanaan presensi atau kelola status kehadiran peserta secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <a href="{{ route('mentor.absensi.show', $absensi) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-4 py-2 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="eye" class="size-4" />
                            <span>Lihat Detail Sesi</span>
                        </a>
                        <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-2 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="arrow-left" class="size-4" />
                            <span>Daftar Sesi</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-4 font-black text-emerald-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="check-circle" class="size-5 shrink-0 text-emerald-700" />
                    <p class="text-xs sm:text-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center gap-3 rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 font-black text-rose-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="exclamation-circle" class="size-5 shrink-0 text-rose-700" />
                    <p class="text-xs sm:text-sm">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Edit Form Container --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-6 flex items-center gap-3 border-b-2 border-slate-100 pb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-200 text-amber-900 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="pencil" class="size-5" />
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Ubah Parameter Sesi Presensi</h2>
                        <p class="text-xs font-bold text-slate-500">Sesuaikan waktu mulai, selesai, batas deadline, atau status sesi</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('mentor.absensi.update', $absensi) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="mulai" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Waktu Mulai <span class="text-rose-500">*</span>
                            </label>
                            <input type="datetime-local" id="mulai" name="mulai"
                                value="{{ old('mulai', $absensi->mulai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mulai') border-rose-500 @enderror" />
                            @error('mulai')<p class="mt-1.5 text-xs font-black text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="selesai" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Waktu Selesai <span class="text-rose-500">*</span>
                            </label>
                            <input type="datetime-local" id="selesai" name="selesai"
                                value="{{ old('selesai', $absensi->selesai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('selesai') border-rose-500 @enderror" />
                            @error('selesai')<p class="mt-1.5 text-xs font-black text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="deadline" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Batas Jam Presensi <span class="text-rose-500">*</span>
                            </label>
                            <input type="time" id="deadline" name="deadline"
                                value="{{ old('deadline', substr((string) $absensi->deadline, 0, 5)) }}"
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deadline') border-rose-500 @enderror" />
                            @error('deadline')<p class="mt-1.5 text-xs font-black text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="deskripsi" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Deskripsi / Catatan Materi
                            </label>
                            <input type="text" id="deskripsi" name="deskripsi"
                                value="{{ old('deskripsi', $absensi->deskripsi) }}"
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Topik atau catatan pertemuan..." />
                        </div>

                        <div>
                            <label for="status" class="block text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider mb-2">
                                Status Sesi Presensi
                            </label>
                            <select id="status" name="status"
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="draft" @selected(old('status', $absensi->status) === 'draft')>Draft</option>
                                <option value="aktif" @selected(old('status', $absensi->status) === 'aktif')>Aktif (Terbuka untuk Peserta)</option>
                                <option value="selesai" @selected(old('status', $absensi->status) === 'selesai')>Selesai (Ditutup)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t-2 border-slate-100 pt-5">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-6 py-2.5 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="check" class="size-4" />
                            <span>Simpan Perubahan Sesi</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Attendance Records Management Table --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Manajemen Kehadiran Peserta</h2>
                        <p class="text-xs font-bold text-slate-500">
                            {{ $details->total() }} peserta terdaftar &middot; {{ $details->where('submitted_at', '!=', null)->count() }} peserta sudah absen
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-blue-100 px-3 py-1 text-xs font-black text-blue-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <flux:icon name="bolt" class="size-3.5" />
                            <span>Kontrol Akses Presensi</span>
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                    <table class="min-w-full divide-y-2 divide-slate-900">
                        <thead class="bg-sky-200">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Peserta</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Waktu Submit</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Akses Mandiri</th>
                                <th class="px-5 py-3.5 text-right text-xs font-black uppercase tracking-wider text-slate-900">Tindakan Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-100 bg-white">
                            @forelse ($details as $detail)
                                <tr class="hover:bg-blue-50/50 transition">
                                    {{-- Nama & Email --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-100 font-black text-indigo-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] text-xs">
                                                {{ $detail->peserta ? $detail->peserta->initials() : '?' }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-black text-slate-900 truncate">{{ $detail->peserta->name ?? '-' }}</p>
                                                <p class="text-xs font-bold text-slate-500 truncate">{{ $detail->peserta->email ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Status Badge --}}
                                    <td class="px-5 py-4 text-center">
                                        @if ($detail->submitted_at)
                                            @if ($detail->status === 'approved')
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-200 px-3 py-1 text-[11px] font-black uppercase text-emerald-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Hadir
                                                </span>
                                            @elseif ($detail->status === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3 py-1 text-[11px] font-black uppercase text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-1 text-[11px] font-black uppercase text-amber-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600 animate-pulse"></span>Menunggu
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-1 text-[11px] font-black uppercase text-slate-600 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Belum Absen
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Waktu Submit --}}
                                    <td class="px-5 py-4 text-xs font-bold text-slate-700">
                                        @if ($detail->submitted_at)
                                            <div class="flex items-center gap-1.5">
                                                <flux:icon name="clock" class="size-3.5 text-blue-600" />
                                                <span>{{ $detail->submitted_at->format('d M Y, H:i') }}</span>
                                            </div>
                                        @else
                                            <span class="text-slate-400 font-normal">-</span>
                                        @endif
                                    </td>

                                    {{-- Unlock Status --}}
                                    <td class="px-5 py-4 text-center">
                                        @if ($detail->is_unlocked)
                                            <span class="inline-flex items-center gap-1 rounded-full border-2 border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                <flux:icon name="lock-open" class="size-3 text-sky-800" />
                                                Dibuka
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-slate-400">-</span>
                                        @endif
                                    </td>

                                    {{-- Aksi Buttons --}}
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5 flex-wrap">

                                            {{-- Approve --}}
                                            @if ($detail->status !== 'approved')
                                                <form method="POST" action="{{ route('mentor.absensi.approve', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none"
                                                        title="Tandai Hadir">
                                                        ✓ Hadir
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Reject --}}
                                            @if ($detail->status !== 'rejected')
                                                <form method="POST" action="{{ route('mentor.absensi.reject', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-2.5 py-1 text-xs font-black text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none"
                                                        title="Tolak Presensi">
                                                        ✕ Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Unlock --}}
                                            @if (! $absensi->isOpen() && ! $detail->submitted_at && ! $detail->is_unlocked)
                                                <form method="POST" action="{{ route('mentor.absensi.unlock', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none"
                                                        title="Buka akses presensi susulan untuk peserta ini">
                                                        🔓 Unlock
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Hapus record --}}
                                            <form method="POST"
                                                action="{{ route('mentor.absensi.detail.destroy', [$absensi, $detail]) }}"
                                                onsubmit="return confirm('Hapus data presensi {{ $detail->peserta->name }}? Status peserta akan di-reset.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-xl border-2 border-slate-900 bg-slate-100 hover:bg-rose-100 hover:text-rose-700 px-2.5 py-1 text-xs font-bold text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition"
                                                    title="Reset data kehadiran peserta">
                                                    Reset
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm font-bold text-slate-400">
                                        Tidak ada peserta terdaftar pada sesi ini.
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
