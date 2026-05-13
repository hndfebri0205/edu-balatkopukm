<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Manajemen Presensi</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Detail Sesi Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Kelas: {{ $absensi->kelas->nama }} &middot; Pertemuan {{ $absensi->pertemuan }}
                </p>
            </section>

            <section class="grid gap-4 lg:grid-cols-4">
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Pertemuan</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $absensi->pertemuan }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Peserta</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalEnrolled }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sudah Absen</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalSubmitted }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Disetujui</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-emerald-600">{{ $totalApproved }}</p>
                </article>
            </section>

            @if (session('success'))
                <div class="rounded-none border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.absensi.edit', $absensi) }}" class="inline-flex items-center rounded-none bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        <flux:icon name="pencil-square" class="mr-2 size-4" />
                        Edit Sesi / Kelola Kehadiran
                    </a>
                    <a href="{{ route('admin.absensi.index') }}" class="inline-flex items-center rounded-none border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <flux:icon name="arrow-left" class="mr-2 size-4" />
                        Kembali ke Daftar
                    </a>
                </div>

                <div class="mt-6">
                    <h2 class="text-base font-semibold text-slate-900">Data Rekap Kehadiran Peserta</h2>
                    <p class="mt-2 text-sm text-slate-600">Daftar kehadiran untuk {{ $absensi->kelas->nama }}.</p>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50">
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">No.</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Nama Peserta</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Email</th>
                                    <th class="px-4 py-3 text-center text-sm font-semibold text-slate-900">Status</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Waktu Submit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($details as $index => $detail)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ ($details->currentPage() - 1) * $details->perPage() + $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-900 font-medium">{{ $detail->peserta->name }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-600">{{ $detail->peserta->email }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if ($detail->submitted_at)
                                                @if ($detail->status === 'approved')
                                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                                        <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                        Disetujui
                                                    </span>
                                                @elseif ($detail->status === 'pending')
                                                    <span class="inline-flex items-center rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-700">
                                                        <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                                        Menunggu
                                                    </span>
                                                @elseif ($detail->status === 'rejected')
                                                    <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                                        <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                        Ditolak
                                                    </span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                                    <span class="mr-1.5 h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Belum Absen
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-slate-600">
                                            @if ($detail->submitted_at)
                                                {{ $detail->submitted_at->format('d M Y H:i') }}
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">
                                            Tidak ada data peserta terdaftar
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($details->hasPages())
                        <div class="mt-4">
                            {{ $details->links() }}
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
