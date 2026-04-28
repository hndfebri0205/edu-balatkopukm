<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="relative overflow-hidden rounded-none border border-blue-900 bg-gradient-to-r from-blue-950 via-blue-900 to-blue-800 px-6 py-8 text-white sm:px-8">
                <div class="absolute -right-20 -top-20 h-52 w-52 rotate-12 rounded-none bg-white/10"></div>
                <div class="absolute right-28 top-4 h-40 w-40 -rotate-12 rounded-none bg-white/5"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-200">Presensi Peserta</p>
                        <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Presensi Harian</h1>
                        <p class="mt-2 text-sm text-blue-100">Klik tombol hadir pada tanggal pertemuan untuk mencatat presensi Anda.</p>
                    </div>
                    <div class="rounded-none bg-white/10 px-4 py-3 text-right backdrop-blur-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-blue-100">Sesi</p>
                        <p class="mt-1 text-2xl font-bold">{{ $attendanceSessions->count() }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-semibold text-slate-900">Daftar Sesi Presensi</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($attendanceSessions as $session)
                        @php
                            $record = $session->details->first();
                        @endphp
                        <article class="rounded-none border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $session->kelas->nama ?? '-' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Pertemuan {{ $session->pertemuan }} · {{ $session->mulai?->format('d M Y') ?? '-' }}</p>
                                </div>

                                @if ($record && $record->submitted_at)
                                    <span class="inline-flex rounded-none bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Sudah Presensi</span>
                                @else
                                    <form method="POST" action="{{ route('peserta.absensi.store') }}">
                                        @csrf
                                        <input type="hidden" name="absensi_id" value="{{ $session->id }}">
                                        <button type="submit" class="inline-flex items-center rounded-none bg-slate-900 px-3 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-white hover:bg-slate-800">
                                            Hadir
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="rounded-none border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                            Tidak ada sesi presensi untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>