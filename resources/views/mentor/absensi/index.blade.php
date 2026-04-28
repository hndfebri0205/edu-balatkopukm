<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="relative overflow-hidden rounded-none border border-blue-900 bg-gradient-to-r from-blue-950 via-blue-900 to-blue-800 px-6 py-8 text-white sm:px-8">
                <div class="absolute -right-20 -top-20 h-52 w-52 rotate-12 rounded-none bg-white/10"></div>
                <div class="absolute right-28 top-4 h-40 w-40 -rotate-12 rounded-none bg-white/5"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-200">Presensi Mentor</p>
                        <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Daftar Sesi Presensi</h1>
                        <p class="mt-2 text-sm text-blue-100">Pantau jadwal presensi dan status kehadiran peserta di kelas Anda.</p>
                    </div>

                    <a href="{{ route('mentor.absensi.create') }}" class="inline-flex items-center rounded-none bg-white px-4 py-2 text-sm font-semibold text-blue-900 transition hover:bg-blue-50">
                        <flux:icon name="plus" class="mr-2 size-4" />
                        Buat Sesi
                    </a>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-3">
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Sesi</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $attendanceSessions->total() }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kelas Dikelola</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $myClasses->count() }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Halaman</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $attendanceSessions->currentPage() }}</p>
                </article>
            </section>

            <section class="rounded-none border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-900">Sesi Presensi Terbaru</h2>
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
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $session->kelas->nama ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $session->pertemuan }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $session->deadline }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-none px-3 py-1 text-xs font-semibold {{ $session->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : ($session->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('mentor.absensi.show', $session) }}" class="inline-flex items-center rounded-none bg-slate-900 px-3 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-slate-800">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada sesi presensi.</td>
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