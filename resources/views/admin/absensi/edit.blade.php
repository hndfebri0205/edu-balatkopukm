<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Manajemen Presensi</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Edit & Kelola Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Pertemuan ke-{{ $absensi->pertemuan }} &mdash; Kelas {{ $absensi->kelas->nama ?? '-' }}
                </p>
            </section>

            @if (session('success'))
                <div class="rounded-none border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-none border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Ubah Data Sesi</h2>
                <form method="POST" action="{{ route('admin.absensi.update', $absensi) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="mulai" class="block text-sm font-semibold text-slate-900">Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" id="mulai" name="mulai"
                                value="{{ old('mulai', $absensi->mulai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="mt-2 block w-full rounded-none border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('mulai') border-red-500 @enderror" />
                            @error('mulai')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="selesai" class="block text-sm font-semibold text-slate-900">Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" id="selesai" name="selesai"
                                value="{{ old('selesai', $absensi->selesai?->format('Y-m-d\TH:i')) }}"
                                required
                                class="mt-2 block w-full rounded-none border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('selesai') border-red-500 @enderror" />
                            @error('selesai')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="deadline" class="block text-sm font-semibold text-slate-900">Batas Presensi (Jam)</label>
                            <input type="time" id="deadline" name="deadline"
                                value="{{ old('deadline', $absensi->deadline) }}"
                                class="mt-2 block w-full rounded-none border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 @error('deadline') border-red-500 @enderror" />
                            @error('deadline')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="deskripsi" class="block text-sm font-semibold text-slate-900">Deskripsi</label>
                            <input type="text" id="deskripsi" name="deskripsi"
                                value="{{ old('deskripsi', $absensi->deskripsi) }}"
                                class="mt-2 block w-full rounded-none border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900"
                                placeholder="Topik atau catatan..." />
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-900">Status</label>
                            <select id="status" name="status"
                                class="mt-2 block w-full rounded-none border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900">
                                <option value="aktif" @selected(old('status', $absensi->status) === 'aktif')>Aktif</option>
                                <option value="selesai" @selected(old('status', $absensi->status) === 'selesai')>Selesai</option>
                                <option value="dibatalkan" @selected(old('status', $absensi->status) === 'dibatalkan')>Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center rounded-none bg-sky-600 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.absensi.show', $absensi) }}"
                            class="inline-flex items-center rounded-none border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal & Kembali
                        </a>
                    </div>
                </form>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Manajemen Kehadiran Peserta</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $details->total() }} peserta terdaftar &middot; {{ $details->where('submitted_at', '!=', null)->count() }} sudah absen
                        </p>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50">
                                <th class="px-4 py-3 text-left font-semibold text-slate-900">Peserta</th>
                                <th class="px-4 py-3 text-center font-semibold text-slate-900">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-900">Waktu Submit</th>
                                <th class="px-4 py-3 text-left font-semibold text-slate-900">Unlock</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($details as $detail)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-900">{{ $detail->peserta->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $detail->peserta->email }}</p>
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        @if ($detail->submitted_at)
                                            @if ($detail->status === 'approved')
                                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                                    <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hadir
                                                </span>
                                            @elseif ($detail->status === 'rejected')
                                                <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                                    <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-red-500"></span>Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-yellow-50 px-2.5 py-1 text-xs font-medium text-yellow-700">
                                                    <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-yellow-500"></span>Menunggu
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                                <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-slate-400"></span>Belum Absen
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $detail->submitted_at ? $detail->submitted_at->format('d M Y H:i') : '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if ($detail->is_unlocked)
                                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-blue-500"></span>Dibuka
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">
                                            @if ($detail->status !== 'approved')
                                                <form method="POST" action="{{ route('admin.absensi.approve', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-none bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">✓ Hadir</button>
                                                </form>
                                            @endif

                                            @if ($detail->status !== 'rejected')
                                                <form method="POST" action="{{ route('admin.absensi.reject', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-none bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-200">✕ Tolak</button>
                                                </form>
                                            @endif

                                            @if (! $absensi->isOpen() && ! $detail->submitted_at && ! $detail->is_unlocked)
                                                <form method="POST" action="{{ route('admin.absensi.unlock', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-none bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-200">🔓 Unlock</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.absensi.detail.destroy', [$absensi, $detail]) }}" onsubmit="return confirm('Hapus record presensi peserta ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-none border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-red-50 hover:text-red-700">Hapus Record</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada peserta terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($details->hasPages())
                    <div class="mt-4">{{ $details->links() }}</div>
                @endif
            </section>

            <section class="rounded-none border border-red-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-red-700">Zona Berbahaya</h2>
                <p class="mt-1 text-sm text-slate-500">Menghapus sesi akan menghapus seluruh data kehadiran peserta pada sesi ini secara permanen.</p>
                <form method="POST" action="{{ route('admin.absensi.destroy', $absensi) }}" class="mt-4" onsubmit="return confirm('Hapus seluruh sesi presensi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-none bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">Hapus Sesi Presensi</button>
                </form>
            </section>

        </div>
    </div>
</x-layouts.app>
