<x-layouts.app>
    <div class="min-h-full bg-slate-100">
        <div class="space-y-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Presensi Mentor</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Buat Sesi Presensi</h1>
                <p class="mt-2 text-sm text-slate-600">Jumlah kelas yang dapat dipilih: {{ $classes->count() }}</p>
            </section>

            <section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Langkah Berikutnya</h2>
                <p class="mt-2 text-sm text-slate-600">Gunakan tombol di bawah untuk membuka form pembuatan sesi presensi.</p>
                <div class="mt-4">
                    <a href="{{ route('mentor.absensi.index') }}" class="inline-flex items-center rounded-none border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <flux:icon name="arrow-left" class="mr-2 size-4" />
                        Kembali ke Daftar Presensi
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>