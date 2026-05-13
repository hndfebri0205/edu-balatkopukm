<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                    <h1 class="text-3xl font-bold text-slate-900">Manajemen Tugas Pembelajaran</h1>
                    <p class="mt-2 text-slate-600">Kelola semua tugas pembelajaran dari seluruh kelas. Edit, hapus, atau pantau pengumpulan tugas.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.tasks.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tambah Tugas</a>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali ke Dashboard</a>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <form method="GET" action="" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:max-w-xl">
                        <input name="q" value="{{ request('q') }}" placeholder="Cari judul tugas..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Cari</button>
                    </form>

                    <form id="bulk-delete-form-tasks" method="POST" action="{{ route('admin.tasks.bulk-destroy') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        @csrf
                        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                            <span id="bulk-selected-count-tasks">0</span>
                            <span>tugas terpilih</span>
                        </div>
                        <button id="bulk-delete-button-tasks" type="submit" disabled class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50" onclick="return confirm('Hapus tugas terpilih?')">Hapus Terpilih</button>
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

            <div class="grid gap-4 lg:grid-cols-4">
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Tugas</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $totalTasks }}</p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Draft</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-slate-900">{{ $draftTasks }}</p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aktif</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-blue-600">{{ $activeTasks }}</p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Selesai</p>
                    <p class="mt-2 text-3xl font-black tracking-tight text-emerald-600">{{ $completedTasks }}</p>
                </article>
            </div>

            @if ($tasks->isEmpty())
                <div class="rounded-xl border border-slate-200 bg-white p-12 text-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-12 w-12 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.66V18.75a2.25 2.25 0 002.25 2.25H18a2.25 2.25 0 002.25-2.25V4.716c0-.713-.463-1.334-1.336-1.524m-5.817 0c.071-.08.147-.157.223-.235a2.25 2.25 0 00-1.617-2.752A2.25 2.25 0 009.75 2.25" />
                    </svg>
                    <p class="mt-3 text-lg font-semibold text-slate-900">Belum ada tugas</p>
                    <p class="mt-1 text-sm text-slate-500">Tugas pembelajaran akan ditampilkan di sini.</p>
                </div>
            @else
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50">
                                    <th class="px-4 py-3"><input id="bulk-toggle-tasks" type="checkbox"></th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Nilai Maks</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($tasks as $task)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" class="bulk-checkbox-task" value="{{ $task->id }}">
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-slate-900">{{ $task->judul }}</p>
                                            <p class="text-sm text-slate-500">{{ $task->kelas->nama ?? '-' }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $task->kelas->nama ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $task->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : ($task->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $task->deadline->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $task->nilai_maksimal }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('admin.tasks.edit', $task) }}" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        {{ $tasks->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
