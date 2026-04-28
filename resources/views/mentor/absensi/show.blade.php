<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Presensi Mentor</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Detail Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">Kelas: {{ $absensi->kelas->nama }}</p>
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
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sudah Submit</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalSubmitted }}</p>
                </article>
                <article class="rounded-none border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Disetujui</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalApproved }}</p>
                </article>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('mentor.absensi.edit', $absensi) }}" class="inline-flex items-center rounded-none bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        <flux:icon name="pencil-square" class="mr-2 size-4" />
                        Edit Sesi
                    </a>
                    <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center rounded-none border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <flux:icon name="arrow-left" class="mr-2 size-4" />
                        Kembali
                    </a>
                </div>

                <div class="mt-6">
                    <h2 class="text-base font-semibold text-slate-900">Rekap Kehadiran</h2>
                    <p class="mt-2 text-sm text-slate-600">Data yang ditampilkan pada halaman ini: {{ $details->total() }} baris.</p>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>