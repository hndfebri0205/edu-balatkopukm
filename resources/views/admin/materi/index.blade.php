<x-layouts.app>
    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Header Banner Claymorphic Blue -->
            <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

                <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="document-text" class="size-3.5" />
                            <span>Admin · Modul</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Materi Pembelajaran</h1>
                        <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                            Kelola semua materi, modul PDF, dan video pelatihan dari seluruh kelas dalam satu panel kontrol.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.materi.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-5 py-3 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="plus" class="size-4 text-slate-950" />
                            <span>Tambah Materi</span>
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white/90 hover:bg-white px-4 py-3 text-xs font-black text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Filter & Bulk Action Claymorphic Bar -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <form method="GET" action="" class="flex w-full flex-col gap-2.5 sm:flex-row sm:items-center lg:max-w-xl">
                        <input name="q" value="{{ request('q') }}" placeholder="Cari judul materi pembelajaran..." class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                        <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] transition-all">
                            <flux:icon name="magnifying-glass" class="size-3.5" />
                            <span>Cari</span>
                        </button>
                    </form>

                    <form id="bulk-delete-form" method="POST" action="{{ route('admin.materi.bulk-destroy') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                        @csrf
                        <div class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <span id="bulk-selected-count" class="font-black text-blue-600">0</span>
                            <span>materi terpilih</span>
                        </div>
                        <button id="bulk-delete-button" type="submit" disabled class="inline-flex items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-4 py-2 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] transition-all disabled:opacity-40 disabled:cursor-not-allowed" onclick="return confirm('Hapus materi terpilih?')">
                            <flux:icon name="trash" class="size-3.5" />
                            <span>Hapus Terpilih</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Table Card Claymorphic -->
            @if ($materials->isEmpty())
                <div class="rounded-3xl border-2 border-slate-900 bg-white p-12 text-center shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="mx-auto flex size-14 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-200 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="document-text" class="size-7 text-slate-900" />
                    </div>
                    <h3 class="mt-4 text-base font-black text-slate-900">Belum Ada Materi Ditemukan</h3>
                    <p class="mt-1 text-xs font-bold text-slate-600">Silakan tambahkan materi baru untuk memulai sesi pembelajaran.</p>
                </div>
            @else
                <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y-2 divide-slate-900">
                            <thead class="bg-blue-50/60">
                                <tr>
                                    <th class="px-5 py-4 w-12 text-center">
                                        <input id="bulk-toggle" type="checkbox" class="size-4 rounded-md border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0">
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Judul & Deskripsi</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Kelas</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Tipe</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Pengunggah</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Tanggal</th>
                                    <th class="px-6 py-4 text-right text-xs font-black uppercase tracking-wider text-slate-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-slate-100 bg-white">
                                @foreach ($materials as $material)
                                    <tr class="hover:bg-sky-50/50 transition-colors">
                                        <td class="px-5 py-4 text-center">
                                            <input type="checkbox" class="bulk-checkbox size-4 rounded-md border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" value="{{ $material->id }}">
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-black text-slate-900">{{ $material->judul }}</p>
                                            <p class="text-xs font-bold text-slate-500 line-clamp-1">{{ Str::limit($material->isi, 60) }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-bold text-blue-800">
                                            {{ $material->kelas->nama ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full border-2 border-slate-900 px-3 py-0.5 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $material->tipe === 'video' ? 'bg-sky-200 text-blue-950' : (in_array($material->tipe, ['pdf', 'ppt'], true) ? 'bg-amber-200 text-amber-950' : 'bg-emerald-200 text-emerald-950') }}">
                                                {{ strtoupper($material->tipe) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-bold text-slate-700">
                                            @if ($material->creator)
                                                <x-creator-badge :creator="$material->creator" />
                                            @else
                                                <span class="text-slate-500">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs font-bold text-slate-600">
                                            {{ $material->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('admin.materi.edit', $material) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                                    <flux:icon name="pencil-square" class="size-3.5" />
                                                    <span>Edit</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t-2 border-slate-900 bg-slate-50 px-6 py-4">
                        {{ $materials->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Script Bulk Delete --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('bulk-delete-form');
            const toggle = document.getElementById('bulk-toggle');
            const button = document.getElementById('bulk-delete-button');
            const countLabel = document.getElementById('bulk-selected-count');

            if (!form || !toggle) return;

            const getCheckboxes = () => Array.from(document.querySelectorAll('.bulk-checkbox'));
            
            const syncState = () => {
                const checked = getCheckboxes().filter(cb => cb.checked);
                countLabel.textContent = checked.length;
                button.disabled = checked.length === 0;
                toggle.checked = getCheckboxes().length > 0 && checked.length === getCheckboxes().length;
            };

            toggle.addEventListener('change', () => {
                getCheckboxes().forEach(cb => cb.checked = toggle.checked);
                syncState();
            });

            document.addEventListener('change', (e) => {
                if (e.target.classList.contains('bulk-checkbox')) syncState();
            });

            form.addEventListener('submit', (e) => {
                const checked = getCheckboxes().filter(cb => cb.checked).map(cb => cb.value);
                document.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                checked.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
            });
        });
    </script>
</x-layouts.app>
