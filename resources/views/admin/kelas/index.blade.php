<x-layouts.app>
<div class="min-h-screen bg-slate-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                <h1 class="text-3xl font-bold text-slate-900">Manajemen Kelas</h1>
                <p class="mt-2 text-slate-600">Daftar seluruh kelas yang terdaftar dalam sistem.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Buat Kelas</a>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali</a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($kelasList as $kelas)
                    <article class="flex flex-col h-full overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm ring-1 ring-slate-900/5 transition-all hover:shadow-md">
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-slate-900">{{ $kelas->nama }}</h3>
                            <p class="text-sm text-slate-500 mb-4">{{ $kelas->program->nama ?? '-' }}</p>
                            
                            <div class="space-y-2 text-sm text-slate-600 mb-5">
                                <p>Mentor: {{ $kelas->mentor->name ?? '-' }}</p>
                                <p>Peserta: {{ $kelas->enrollments->count() }}/{{ $kelas->kapasitas }}</p>
                                <p>Status: <span class="capitalize">{{ $kelas->status }}</span></p>
                            </div>

                            <div class="mt-auto flex gap-2">
                                <a href="{{ route('admin.kelas.index', ['edit' => $kelas->id]) }}" class="flex-1 text-center rounded-lg border border-slate-200 py-2 text-sm font-semibold hover:bg-slate-50">Edit</a>
                                <form action="{{ route('admin.kelas.destroy', $kelas) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg border border-rose-200 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
