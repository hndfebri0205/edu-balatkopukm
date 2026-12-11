<x-layouts.app>
    <div class="min-h-full bg-[#F0F5FF]">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- Hero Banner -->
            <section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                            Kehadiran Pelatihan
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Presensi Harian</h1>
                        <p class="mt-1 text-xs sm:text-sm font-medium text-blue-100">Klik tombol hadir pada tanggal pertemuan untuk mencatat presensi Anda.</p>
                    </div>
                    <div class="rounded-2xl border-2 border-slate-900 bg-sky-200 px-5 py-3 text-center sm:text-right text-slate-900 shadow-[3px_3px_0px_0px_#0f172a]">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-700">Total Sesi</p>
                        <p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $attendanceSessions->count() }}</p>
                    </div>
                </div>
            </section>

            @if (session('success') || session('status'))
                <div role="status" class="rounded-2xl border-2 border-slate-900 bg-emerald-300 px-5 py-4 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] flex items-center gap-3">
                    <flux:icon name="check-circle" class="size-5 shrink-0 text-slate-950" />
                    <span>{{ session('success') ?? session('status') }}</span>
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div role="alert" class="rounded-2xl border-2 border-slate-900 bg-rose-200 px-5 py-4 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] space-y-1">
                    @if (session('error'))
                        <p class="font-black">{{ session('error') }}</p>
                    @endif
                    @foreach ($errors->all() as $error)
                        <p class="font-black">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- List Sesi Presensi -->
            <section class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900">Daftar Sesi Presensi</h2>
                    <span class="rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-0.5 text-xs font-bold text-slate-800 shadow-[1px_1px_0px_0px_#0f172a]">
                        Hari Ini &amp; Terbuka
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse ($attendanceSessions as $session)
                        @php
                            $record = $session->details->first();
                            $isRejected = (bool) ($record && $record->status === 'rejected');
                            $isSubmitted = (bool) ($record && $record->submitted_at && ! $isRejected);
                            $canAttend = $session->isOpen() || (bool) ($record?->is_unlocked);
                        @endphp
                        <article class="rounded-2xl border-2 border-slate-900 {{ $isSubmitted ? 'bg-emerald-50/70' : ($isRejected ? 'bg-rose-50/70' : 'bg-slate-50 hover:bg-sky-50/60') }} p-4 shadow-[3px_3px_0px_0px_#0f172a] transition-all">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-base font-black text-slate-900">{{ $session->kelas->nama ?? '-' }}</h3>
                                    <p class="mt-1 text-xs font-bold text-slate-700">
                                        Pertemuan {{ $session->pertemuan }} &bull;
                                        {{ $session->mulai?->format('d M Y, H:i') ?? '-' }}
                                        @if ($session->selesai)
                                            s/d {{ $session->selesai->format('d M Y, H:i') }}
                                        @endif
                                        @if ($session->deadline)
                                            &bull; Batas {{ substr($session->deadline, 0, 5) }}
                                        @endif
                                    </p>
                                    @if ($isRejected)
                                        <p class="mt-1.5 text-xs font-black text-rose-800">
                                            Presensi Anda ditolak oleh admin atau mentor.
                                        </p>
                                    @elseif ($isSubmitted)
                                        <p class="mt-1.5 text-xs font-black text-emerald-900">
                                            Notifikasi: Kehadiran Anda sudah tercatat pada {{ $record->submitted_at->format('d M Y, H:i') }}.
                                        </p>
                                    @elseif (! $canAttend)
                                        <p class="mt-1.5 text-xs font-bold text-rose-800">
                                            Jendela presensi belum dibuka atau sudah ditutup. Hubungi admin atau mentor jika membutuhkan akses susulan.
                                        </p>
                                    @endif
                                </div>

                                @if ($isRejected)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                        <flux:icon name="x-circle" class="size-3.5" aria-hidden="true" />
                                        <span>Presensi Ditolak</span>
                                    </span>
                                @elseif ($isSubmitted)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                        <flux:icon name="check" class="size-3.5" />
                                        <span>Sudah Presensi</span>
                                    </span>
                                @elseif ($canAttend)
                                    <form method="POST" action="{{ route('peserta.absensi.store') }}">
                                        @csrf
                                        <input type="hidden" name="absensi_id" value="{{ $session->id }}">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-5 py-2 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all shrink-0">
                                            <flux:icon name="check" class="size-3.5" />
                                            <span>Konfirmasi Hadir</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                                        <flux:icon name="lock-closed" class="size-3.5" />
                                        <span>Presensi Ditutup</span>
                                    </span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm font-bold text-slate-500">
                            Tidak ada sesi presensi untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
