<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Semua Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 h-full">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between overflow-hidden rounded-none bg-linear-to-r from-sky-700 to-sky-600 p-8 shadow-xl shadow-sky-400/20">
                <div class="space-y-3 text-white">
                    <p class="text-xs font-semibold uppercase tracking-[0.32em] text-sky-200/80">Manajemen Kelas</p>
                    <h3 class="text-3xl font-bold">Daftar Semua Kelas</h3>
                    <p class="max-w-2xl text-sm text-sky-100/90">Lihat dan kelola seluruh kelas yang terdaftar dalam sistem Edu Balatkop UKM.</p>
                </div>
                <div>
                    <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center justify-center rounded-none bg-white px-4 py-3 text-sm font-semibold text-sky-700 transition hover:bg-slate-100">
                        <flux:icon.plus />
                        <span class="ml-2">Buat Kelas Baru</span>
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($kelasList as $kelas)
                    @php
                        $patterns = [
                            'from-pink-400 to-rose-500',
                            'from-emerald-400 to-teal-500',
                            'from-sky-500 to-blue-600',
                            'from-slate-300 to-slate-400',
                            'from-purple-400 to-fuchsia-500'
                        ];
                        $bgClass = $patterns[$loop->index % count($patterns)];
                    @endphp
                    <article class="flex flex-col h-full overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm ring-1 ring-slate-900/5 transition-all hover:shadow-md">
                        <!-- Top Image Area -->
                        <div class="relative h-36 w-full bg-linear-to-br {{ $bgClass }}">
                            <div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, #000 25%, transparent 25%, transparent 75%, #000 75%, #000), repeating-linear-gradient(45deg, #000 25%, white 25%, white 75%, #000 75%, #000); background-position: 0 0, 10px 10px; background-size: 20px 20px;"></div>
                            
                            <div class="absolute right-3 top-3 flex items-center justify-center rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white shadow-sm backdrop-blur-sm">
                                {{ ucfirst($kelas->status) }}
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="flex flex-1 flex-col p-5">
                            <h4 class="mb-3 text-lg font-medium leading-snug text-slate-900 line-clamp-3">
                                {{ $kelas->nama }}
                            </h4>
                            
                            <div class="mb-5 flex flex-col gap-2 text-sm text-slate-600">
                                <div class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776" />
                                    </svg>
                                    <span class="line-clamp-2">{{ $kelas->program->nama ?? 'Pendidikan Balatkop UKM' }}</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>{{ $kelas->enrollments->count() }} Peserta / {{ $kelas->kapasitas }} Kapasitas</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                    </svg>
                                    <span>{{ $kelas->kode_kelas }}</span>
                                </div>
                            </div>

                            <div class="mt-auto flex flex-col gap-4">
                                <a href="{{ route('admin.kelas.show', $kelas) }}" class="flex w-full items-center justify-center rounded-sm bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                                    Kelola Detail Kelas
                                </a>

                                <a href="{{ route('admin.kelas.index', ['edit' => $kelas->id]) }}" class="flex w-full items-center justify-center rounded-sm border border-blue-200 bg-blue-50 px-4 py-2 font-semibold text-blue-700 transition hover:bg-blue-100">
                                    Edit Kelas & Alur
                                </a>

                                <div>
                                    <div class="mb-1 text-xs text-slate-600 font-medium">
                                        Status: {{ ucfirst($kelas->status) }}
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-slate-100">
                                        <div class="h-full bg-blue-400" style="width: {{ $kelas->status === 'aktif' ? '100' : '0' }}%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-none border border-slate-200 bg-white p-8 shadow-lg shadow-slate-300/20 lg:col-span-3">
                        <p class="text-slate-600">Belum ada kelas yang terdaftar. Klik tombol "Buat Kelas Baru" untuk menambahkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>