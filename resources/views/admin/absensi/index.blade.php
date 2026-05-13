<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="relative overflow-hidden rounded-none border border-blue-900 bg-gradient-to-r from-blue-950 via-blue-900 to-blue-800 px-6 py-8 text-white sm:px-8">
                <div class="absolute -right-20 -top-20 h-52 w-52 rotate-12 rounded-none bg-white/10"></div>
                <div class="absolute right-28 top-4 h-40 w-40 -rotate-12 rounded-none bg-white/5"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-200">Manajemen Platform</p>
                        <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Presensi Seluruh Kelas</h1>
                        <p class="mt-2 text-sm text-blue-100">Pantau dan kelola seluruh jadwal presensi serta kehadiran peserta di semua kelas.</p>
                    </div>

                    <a href="{{ route('admin.absensi.create') }}" class="inline-flex items-center rounded-none bg-white px-4 py-2 text-sm font-semibold text-blue-900 transition hover:bg-blue-50">
                        <flux:icon name="plus" class="mr-2 size-4" />
                        Buat Sesi Baru
                    </a>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-3">
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Sesi Presensi</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $attendanceSessions->total() }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Kelas</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalClasses }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Halaman Aktif</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $attendanceSessions->currentPage() }}</p>
                </article>
            </section>

            @if(session('success'))
                <div class="rounded-none border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="rounded-none border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-900">Daftar Sesi Presensi Terbaru</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pertemuan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Deadline</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($attendanceSessions as $session)
                                <tr class="hover:bg-blue-50/40">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-slate-900">{{ $session->kelas->nama ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">{{ $session->kelas->program->nama ?? '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">Pertemuan ke-{{ $session->pertemuan }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ \Illuminate\Support\Carbon::parse($session->deadline)->format('H:i') }} ({{ \Illuminate\Support\Carbon::parse($session->mulai)->format('d M Y') }})</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-none px-3 py-1 text-xs font-semibold {{ $session->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : ($session->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.absensi.show', $session) }}" class="inline-flex items-center rounded-none bg-slate-900 px-3 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-slate-800">Detail</a>
                                            <form action="{{ route('admin.absensi.destroy', $session) }}" method="POST" onsubmit="return confirm('Hapus sesi presensi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-none border border-rose-200 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-rose-600 hover:bg-rose-50">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada sesi presensi yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 sm:px-6">
                    {{ $attendanceSessions->links() }}
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
