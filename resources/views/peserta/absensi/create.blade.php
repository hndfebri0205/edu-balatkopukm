<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Presensi Peserta</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Konfirmasi Kehadiran</h1>
                <p class="mt-2 text-sm text-slate-600">Kelas: {{ $absensi->kelas->nama }}</p>
                <p class="mt-1 text-sm text-slate-600">Deadline presensi: {{ $absensi->deadline }}</p>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Status Waktu</h2>
                <p class="mt-2 text-sm text-slate-600">
                    @if ($timeRemaining)
                        Presensi masih dibuka. Klik tombol hadir untuk mencatat kehadiran Anda.
                    @else
                        Waktu presensi sudah melewati deadline.
                    @endif
                </p>

                <div class="mt-4">
                    <form method="POST" action="{{ route('peserta.absensi.store') }}" class="inline-flex">
                        @csrf
                        <input type="hidden" name="absensi_id" value="{{ $absensi->id }}">
                        <button type="submit" class="inline-flex items-center rounded-none bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Saya Hadir</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>