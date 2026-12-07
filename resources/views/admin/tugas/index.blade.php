<x-layouts.app>
    <div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Hero Banner Claymorphic Blue -->
            <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
                <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

                <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <flux:icon name="clipboard-document-list" class="size-3.5" />
                            <span>Admin · Tugas</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Manajemen Tugas Pembelajaran</h1>
                        <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                            Kelola semua penugasan dari seluruh kelas pelatihan. Edit batas waktu, bobot nilai, atau pantau pengumpulan tugas peserta.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.tugas.create') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-200 px-5 py-3 text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            <flux:icon name="plus" class="size-4 text-slate-950" />
                            <span>Tambah Tugas</span>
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

            <!-- 4 Metric Cards Claymorphic -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Tugas</span>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalTasks }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Seluruh tugas terdata</span>
                </div>

                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Draft</span>
                    <p class="mt-2 text-3xl font-black text-amber-600">{{ $draftTasks }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Belum dipublikasikan</span>
                </div>

                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Aktif</span>
                    <p class="mt-2 text-3xl font-black text-blue-600">{{ $activeTasks }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Sedang berlangsung</span>
                </div>

                <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">Selesai</span>
                    <p class="mt-2 text-3xl font-black text-emerald-600">{{ $completedTasks }}</p>
                    <span class="mt-1 inline-block text-[11px] font-bold text-slate-500">Telah dinilai / tuntas</span>
                </div>
            </div>

            <!-- Filter & Bulk Action Claymorphic Bar -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-6 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <form method="GET" action="" class="flex w-full flex-col gap-2.5 sm:flex-row sm:items-center lg:max-w-xl">
                        <input name="q" value="{{ request('q') }}" placeholder="Cari judul tugas..." class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                        <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] transition-all">
                            <flux:icon name="magnifying-glass" class="size-3.5" />
                            <span>Cari</span>
                        </button>
                    </form>

                    <form id="bulk-delete-form-tasks" method="POST" action="{{ route('admin.tugas.bulk-destroy') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                        @csrf
                        <div class="flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            <span id="bulk-selected-count-tasks" class="font-black text-blue-600">0</span>
                            <span>tugas terpilih</span>
                        </div>
                        <button id="bulk-delete-button-tasks" type="submit" disabled class="inline-flex items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-4 py-2 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] transition-all disabled:opacity-40 disabled:cursor-not-allowed" onclick="return confirm('Hapus tugas terpilih?')">
                            <flux:icon name="trash" class="size-3.5" />
                            <span>Hapus Terpilih</span>
                        </button>
                    </form>
                </div>
            </div>

            <script>
                (function () {
                    const form = document.getElementById('bulk-delete-form-tasks');
                    const toggle = document.getElementById('bulk-toggle-tasks');
                    const button = document.getElementById('bulk-delete-button-tasks');
                    const count = document.getElementById('bulk-selected-count-tasks');

                    if (! form || ! toggle || ! button || ! count) {
                        return;
                    }

                    const checkboxes = () => Array.from(document.querySelectorAll('.bulk-checkbox-task'));
                    const selected = () => checkboxes().filter((checkbox) => checkbox.checked);

                    const syncState = () => {
                        const checked = selected();
                        count.textContent = checked.length.toString();
                        button.disabled = checked.length === 0;
                        toggle.checked = checkboxes().length > 0 && checked.length === checkboxes().length;
                    };

                    form.addEventListener('submit', function (e) {
                        const checked = selected().map((checkbox) => checkbox.value);

                        if (checked.length === 0) {
                            e.preventDefault();
                            return;
                        }

                        document.querySelectorAll('input[name="ids[]"]').forEach((node) => node.remove());
                        checked.forEach((id) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'ids[]';
                            input.value = id;
                            form.appendChild(input);
                        });
                    });

                    toggle.addEventListener('change', function () {
                        checkboxes().forEach((checkbox) => {
                            checkbox.checked = toggle.checked;
                        });
                        syncState();
                    });

                    checkboxes().forEach((checkbox) => {
                        checkbox.addEventListener('change', syncState);
                    });

                    syncState();
                })();
            </script>

            <!-- Table Card Claymorphic -->
            @if ($tasks->isEmpty())
                <div class="rounded-3xl border-2 border-slate-900 bg-white p-12 text-center shadow-[4px_4px_0px_0px_#0f172a]">
                    <div class="mx-auto flex size-14 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-200 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="clipboard-document-list" class="size-7 text-slate-900" />
                    </div>
                    <h3 class="mt-4 text-base font-black text-slate-900">Belum Ada Tugas Ditemukan</h3>
                    <p class="mt-1 text-xs font-bold text-slate-600">Buat penugasan baru untuk mulai menguji pemahaman peserta pelatihan.</p>
                </div>
            @else
                <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y-2 divide-slate-900">
                            <thead class="bg-blue-50/60">
                                <tr>
                                    <th class="px-5 py-4 w-12 text-center">
                                        <input id="bulk-toggle-tasks" type="checkbox" class="size-4 rounded-md border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0">
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Judul & Kelas</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Batas Waktu</th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider text-slate-700">Nilai Maks</th>
                                    <th class="px-6 py-4 text-right text-xs font-black uppercase tracking-wider text-slate-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-slate-100 bg-white">
                                @foreach ($tasks as $task)
                                    <tr class="hover:bg-sky-50/50 transition-colors">
                                        <td class="px-5 py-4 text-center">
                                            <input type="checkbox" class="bulk-checkbox-task size-4 rounded-md border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0" value="{{ $task->id }}">
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-black text-slate-900">{{ $task->judul }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                                <span class="text-xs font-bold text-blue-700">{{ $task->kelas->nama ?? '-' }}</span>
                                                <x-creator-badge :creator="$task->creator" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full border-2 border-slate-900 px-3 py-0.5 text-xs font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a] {{ $task->status === 'aktif' ? 'bg-emerald-300 text-slate-950' : ($task->status === 'draft' ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-bold text-slate-700">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center gap-1 rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                                {{ $task->nilai_maksimal }} Poin
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('admin.tugas.edit', $task) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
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
                        {{ $tasks->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
