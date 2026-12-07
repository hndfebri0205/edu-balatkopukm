<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Kelola Semua Kelas') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Hero Banner Claymorphic Blue -->
            <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <!-- Playful Decorative Circles -->
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

                <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="book-open" class="size-3.5" />
                            <span>Manajemen Kelas</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Daftar Semua Kelas</h1>
                        <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                            Lihat dan kelola seluruh kelas, alur pelatihan, penetapan mentor, dan peserta yang terdaftar di sistem Akademi Balatkop UKM.
                        </p>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-5 py-3 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon.plus class="size-4 text-slate-950" />
                            <span>Buat Kelas Baru</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Grid Kelas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($kelasList as $kelas)
                    @php
                        $patterns = [
                            ['from-sky-400 to-blue-600', 'bg-sky-200 text-sky-950'],
                            ['from-emerald-400 to-teal-600', 'bg-emerald-200 text-emerald-950'],
                            ['from-indigo-400 to-blue-700', 'bg-indigo-200 text-indigo-950'],
                            ['from-amber-400 to-orange-500', 'bg-amber-200 text-amber-950'],
                            ['from-purple-400 to-fuchsia-600', 'bg-purple-200 text-purple-950']
                        ];
                        $stylePair = $patterns[$loop->index % count($patterns)];
                    @endphp
                    <article class="flex flex-col rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all">
                        <!-- Top Header Badge & Visual -->
                        <div class="relative mb-5 overflow-hidden rounded-2xl border-2 border-slate-900 bg-gradient-to-r {{ $stylePair[0] }} p-5 text-white shadow-[2px_2px_0px_0px_#0f172a]">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full border-2 border-slate-900 bg-white px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    {{ $kelas->kode_kelas }}
                                </span>
                                <span class="rounded-full border-2 border-slate-900 {{ $kelas->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : 'bg-slate-200 text-slate-800' }} px-3 py-0.5 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                    {{ ucfirst($kelas->status) }}
                                </span>
                            </div>
                            <div class="mt-4 flex items-center gap-2">
                                <flux:icon name="book-open" class="size-6 text-white drop-shadow-sm" />
                                <span class="text-xs font-black uppercase tracking-wider text-sky-100">
                                    {{ $kelas->program->nama ?? 'Program Balatkop' }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="flex flex-1 flex-col justify-between">
                            <div>
                                <h4 class="text-lg font-black leading-snug text-slate-900 line-clamp-2">
                                    {{ $kelas->nama }}
                                </h4>
                                
                                <div class="mt-4 space-y-2 text-xs font-bold text-slate-700">
                                    <div class="flex items-center gap-2 rounded-xl border-2 border-slate-900 bg-slate-50 px-3 py-2 shadow-[2px_2px_0px_0px_#0f172a]">
                                        <flux:icon name="user-group" class="size-4 shrink-0 text-blue-600" />
                                        <span>{{ $kelas->enrollments->count() }} Peserta / {{ $kelas->kapasitas }} Kapasitas</span>
                                    </div>
                                    <div class="flex items-center gap-2 rounded-xl border-2 border-slate-900 bg-slate-50 px-3 py-2 shadow-[2px_2px_0px_0px_#0f172a]">
                                        <flux:icon name="academic-cap" class="size-4 shrink-0 text-emerald-600" />
                                        <span class="truncate">Mentor: {{ $kelas->mentor->name ?? 'Belum Ditentukan' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 space-y-2">
                                <a href="{{ route('admin.kelas.show', $kelas) }}" class="flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 py-2.5 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                    <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                                    <span>Kelola Detail Kelas</span>
                                </a>

                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('admin.kelas.index', ['edit' => $kelas->id]) }}" class="flex items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-sky-100 hover:bg-sky-200 py-2 text-xs font-black text-blue-900 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                        <flux:icon name="pencil-square" class="size-3.5" />
                                        <span>Edit Kelas</span>
                                    </a>

                                    <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ addslashes($kelas->nama) }}? Semua materi, tugas, kuis, dan data peserta di kelas ini akan terhapus secara permanen.');" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 py-2 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                                            <flux:icon name="trash" class="size-3.5 text-rose-700" />
                                            <span>Hapus Kelas</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border-2 border-slate-900 bg-white p-8 text-center shadow-[4px_4px_0px_0px_#0f172a] lg:col-span-3">
                        <div class="mx-auto flex size-14 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-200 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="book-open" class="size-7 text-slate-900" />
                        </div>
                        <h3 class="mt-4 text-base font-black text-slate-900">Belum Ada Kelas Terdaftar</h3>
                        <p class="mt-1 text-xs font-bold text-slate-600">Klik tombol "Buat Kelas Baru" di atas untuk menambahkan kelas pertama Anda.</p>
                        <div class="mt-5">
                            <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a]">
                                <flux:icon.plus class="size-4" />
                                <span>Buat Kelas Sekarang</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
