<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                Mode Edit &amp; Manajemen
                            </span>
                            <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                Pertemuan ke-{{ $absensi->pertemuan }} &middot; {{ $absensi->kelas->nama ?? '-' }}
                            </span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Edit &amp; Kelola Presensi</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">
                            Perbarui jadwal pelaksanaan presensi atau kelola status kehadiran peserta secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <a href="{{ route('admin.absensi.show', $absensi) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-4 py-2 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-all cursor-pointer">
                            <flux:icon name="eye" class="size-4" aria-hidden="true" />
                            <span>Lihat Detail Sesi</span>
                        </a>
                        <a href="{{ route('admin.absensi.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-2 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-all cursor-pointer">
                            <flux:icon name="arrow-left" class="size-4" aria-hidden="true" />
                            <span>Daftar Sesi</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Flash Messages & Validation --}}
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
            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 font-black text-rose-900 shadow-[3px_3px_0px_0px_#0f172a]">
                    <flux:icon name="exclamation-circle" class="size-5 shrink-0 text-rose-700 mt-0.5" aria-hidden="true" />
                    <div>
                        <p class="text-xs sm:text-sm font-black mb-1">Periksa kembali data yang dimasukkan:</p>
                        <ul class="list-disc pl-5 text-xs font-bold space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Edit Form Container --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-6 flex items-center gap-3 border-b-2 border-slate-100 pb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-slate-900 bg-amber-200 text-amber-900 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="pencil" class="size-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Ubah Data Sesi Presensi</h2>
                        <p class="text-xs font-bold text-slate-600">Sesuaikan waktu mulai, selesai, batas jam presensi, deskripsi, atau status sesi</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.absensi.update', $absensi) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="mulai" class="mb-2 block text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900">
                                Waktu Mulai <span class="text-rose-600">*</span>
                            </label>
                            <input type="datetime-local" id="mulai" name="mulai"
                                value="{{ old('mulai', $absensi->mulai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mulai') border-rose-500 @enderror" />
                            @error('mulai')<p class="mt-1.5 text-xs font-black text-rose-700">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="selesai" class="mb-2 block text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900">
                                Waktu Selesai <span class="text-rose-600">*</span>
                            </label>
                            <input type="datetime-local" id="selesai" name="selesai"
                                value="{{ old('selesai', $absensi->selesai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('selesai') border-rose-500 @enderror" />
                            @error('selesai')<p class="mt-1.5 text-xs font-black text-rose-700">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="deadline" class="mb-2 block text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900">
                                Batas Presensi (Jam)
                            </label>
                            <input type="time" id="deadline" name="deadline"
                                value="{{ old('deadline', substr((string) $absensi->deadline, 0, 5)) }}"
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deadline') border-rose-500 @enderror" />
                            @error('deadline')<p class="mt-1.5 text-xs font-black text-rose-700">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="deskripsi" class="mb-2 block text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900">
                                Deskripsi / Catatan Materi
                            </label>
                            <input type="text" id="deskripsi" name="deskripsi"
                                value="{{ old('deskripsi', $absensi->deskripsi) }}"
                                class="block w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Topik atau catatan..." />
                        </div>

                        <div>
                            <label for="status" class="mb-2 block text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900">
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

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t-2 border-slate-100 pt-5">
                        <a href="{{ route('admin.absensi.show', $absensi) }}" class="rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer">
                            Batal &amp; Kembali
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-6 py-2.5 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer">
                            <flux:icon name="check" class="size-4" aria-hidden="true" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Attendance Records Management Table --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Manajemen Kehadiran Peserta</h2>
                        <p class="text-xs font-bold text-slate-600">
                            {{ $details->total() }} peserta terdaftar &middot; {{ $details->where('submitted_at', '!=', null)->count() }} peserta sudah absen
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-blue-100 px-3 py-1 text-xs font-black text-blue-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] self-start sm:self-auto">
                        <flux:icon name="bolt" class="size-3.5" aria-hidden="true" />
                        <span>Kontrol Akses Presensi</span>
                    </span>
                </div>

                <div class="overflow-x-auto rounded-2xl border-2 border-slate-900">
                    <table class="min-w-full divide-y-2 divide-slate-900">
                        <thead class="bg-sky-200">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Peserta</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs font-black uppercase tracking-wider text-slate-900">Waktu Submit</th>
                                <th class="px-5 py-3.5 text-center text-xs font-black uppercase tracking-wider text-slate-900">Unlock</th>
                                <th class="px-5 py-3.5 text-right text-xs font-black uppercase tracking-wider text-slate-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-100 bg-white">
                            @forelse ($details as $detail)
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-indigo-100 font-black text-indigo-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] text-xs">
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
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>Hadir
                                                </span>
                                            @elseif ($detail->status === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3 py-1 text-[11px] font-black uppercase text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-700"></span>Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-1 text-[11px] font-black uppercase text-amber-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-700 animate-pulse"></span>Menunggu
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-1 text-[11px] font-black uppercase text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>Belum Absen
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-xs font-bold text-slate-700">
                                        @if ($detail->submitted_at)
                                            <div class="flex items-center gap-1.5">
                                                <flux:icon name="clock" class="size-3.5 text-blue-600" aria-hidden="true" />
                                                <span>{{ $detail->submitted_at->format('d M Y, H:i') }}</span>
                                            </div>
                                        @else
                                            <span class="text-slate-500 font-bold">-</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($detail->is_unlocked)
                                            <span class="inline-flex items-center gap-1 rounded-full border-2 border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                <flux:icon name="lock-open" class="size-3 text-sky-900" aria-hidden="true" />
                                                Dibuka
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-slate-500">-</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                            @if ($detail->status !== 'approved')
                                                <form method="POST" action="{{ route('admin.absensi.approve', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer" title="Tandai Hadir">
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
                                                    <button type="submit" class="rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer" title="Buka akses presensi susulan untuk peserta ini">
                                                        🔓 Unlock
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.absensi.detail.destroy', [$absensi, $detail]) }}" onsubmit="return confirm('Hapus record presensi peserta ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-xl border-2 border-slate-900 bg-slate-100 hover:bg-rose-100 hover:text-rose-800 px-2.5 py-1 text-xs font-bold text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition cursor-pointer">
                                                    Hapus Record
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm font-bold text-slate-600">
                                        Tidak ada peserta terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($details->hasPages())
                    <div class="mt-5">{{ $details->links() }}</div>
                @endif
            </section>

            {{-- Zona Berbahaya --}}
            <section class="rounded-3xl border-2 border-slate-900 bg-rose-50/80 p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-rose-900">Zona Berbahaya</h2>
                        <p class="mt-1 text-xs sm:text-sm font-bold text-rose-800">
                            Menghapus sesi akan menghapus seluruh data kehadiran peserta pada sesi ini secara permanen.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.absensi.destroy', $absensi) }}" onsubmit="return confirm('Hapus seluruh sesi presensi ini?')" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-rose-600 hover:bg-rose-700 px-5 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer">
                            <flux:icon name="trash" class="size-4" aria-hidden="true" />
                            <span>Hapus Sesi Presensi</span>
                        </button>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-layouts.app>
