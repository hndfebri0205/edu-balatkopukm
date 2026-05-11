<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

            {{-- Header --}}
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Presensi Mentor</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Edit Sesi Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Pertemuan ke-{{ $absensi->pertemuan }} &mdash; Kelas {{ $absensi->kelas->nama ?? '-' }}
                </p>
            </section>

            {{-- Flash Messages --}}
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

            {{-- Edit Form --}}
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Ubah Data Sesi</h2>
                <form method="POST" action="{{ route('mentor.absensi.update', $absensi) }}" class="mt-4 space-y-4">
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
                        <button type="submit" class="inline-flex items-center rounded-none bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('mentor.absensi.show', $absensi) }}"
                            class="inline-flex items-center rounded-none border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Lihat Detail
                        </a>
                        <a href="{{ route('mentor.absensi.index') }}"
                            class="inline-flex items-center text-sm text-slate-500 hover:text-slate-700">
                            &larr; Kembali ke Daftar
                        </a>
                    </div>
                </form>
            </section>

            {{-- Attendance Records Management --}}
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Manajemen Kehadiran Peserta</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $details->total() }} peserta terdaftar &middot;
                            {{ $details->where('submitted_at', '!=', null)->count() }} sudah absen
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
                                    {{-- Nama & Email --}}
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-900">{{ $detail->peserta->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $detail->peserta->email }}</p>
                                    </td>

                                    {{-- Status Badge --}}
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

                                    {{-- Waktu Submit --}}
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $detail->submitted_at ? $detail->submitted_at->format('d M Y H:i') : '-' }}
                                    </td>

                                    {{-- Unlock Status --}}
                                    <td class="px-4 py-3">
                                        @if ($detail->is_unlocked)
                                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-blue-500"></span>Dibuka
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
                                    </td>

                                    {{-- Aksi Buttons --}}
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">

                                            {{-- Approve (jika belum approved) --}}
                                            @if ($detail->status !== 'approved')
                                                <form method="POST" action="{{ route('mentor.absensi.approve', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-none bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"
                                                        title="Tandai Hadir">
                                                        ✓ Hadir
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Reject (jika belum rejected) --}}
                                            @if ($detail->status !== 'rejected')
                                                <form method="POST" action="{{ route('mentor.absensi.reject', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-none bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-200"
                                                        title="Tolak">
                                                        ✕ Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Unlock (jika window sudah tutup & belum submit & belum di-unlock) --}}
                                            @if (! $absensi->isOpen() && ! $detail->submitted_at && ! $detail->is_unlocked)
                                                <form method="POST" action="{{ route('mentor.absensi.unlock', [$absensi, $detail]) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="rounded-none bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-200"
                                                        title="Buka akses presensi untuk peserta ini">
                                                        🔓 Unlock
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Hapus record presensi peserta ini --}}
                                            <form method="POST"
                                                action="{{ route('mentor.absensi.detail.destroy', [$absensi, $detail]) }}"
                                                onsubmit="return confirm('Hapus data presensi {{ $detail->peserta->name }}? Peserta akan kembali ke status belum absen.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-none border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-red-300 hover:bg-red-50 hover:text-red-700"
                                                    title="Hapus record presensi peserta ini">
                                                    Hapus Record
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                        Tidak ada peserta terdaftar pada sesi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($details->hasPages())
                    <div class="mt-4">{{ $details->links() }}</div>
                @endif
            </section>

            {{-- Danger Zone: Hapus Sesi --}}
            <section class="rounded-none border border-red-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-red-700">Zona Berbahaya</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Menghapus sesi akan menghapus <strong>seluruh data kehadiran</strong> peserta pada sesi ini secara permanen.
                </p>
                <form method="POST" action="{{ route('mentor.absensi.destroy', $absensi) }}" class="mt-4"
                    onsubmit="return confirm('Hapus seluruh sesi presensi Pertemuan {{ $absensi->pertemuan }}?\n\nSemua data kehadiran peserta akan HILANG permanen!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center rounded-none bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Hapus Sesi Presensi Ini
                    </button>
                </form>
            </section>

        </div>
    </div>
</x-layouts.app>