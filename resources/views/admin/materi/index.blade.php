<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Header --}}
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                    <h1 class="text-3xl font-bold text-slate-900">Manajemen Materi Pembelajaran</h1>
                    <p class="mt-2 text-slate-600">Kelola semua materi pembelajaran dari seluruh kelas dan program di satu tempat.</p>
                </div>
                <div class=\"flex items-center gap-2\">
                    <a href=\"{{ route('admin.materi.create') }}\" class=\"inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700\">Tambah Materi</a>
                    <a href=\"{{ route('admin.dashboard') }}\" class=\"inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100\">Kembali ke Dashboard</a>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filter & Bulk Action --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <form method="GET" action="" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:max-w-xl">
                        <input name="q" value="{{ request('q') }}" placeholder="Cari judul materi..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Cari</button>
                    </form>

                    <form id=\"bulk-delete-form\" method=\"POST\" action=\"{{ route('admin.materi.bulk-destroy') }}\" class=\"flex flex-col gap-2 sm:flex-row sm:items-center\">
                        @csrf
                        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                            <span id="bulk-selected-count">0</span>
                            <span>materi terpilih</span>
                        </div>
                        <button id="bulk-delete-button" type="submit" disabled class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50" onclick="return confirm('Hapus materi terpilih?')">Hapus Terpilih</button>
                    </form>
                </div>
            </div>

            {{-- Logika Penampilan Data --}}
            @if ($materials->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-white py-12 text-center">
                    <p class="text-slate-500">Belum ada materi yang ditemukan.</p>
                </div>
            @else
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50">
                                    <th class="px-4 py-3"><input id="bulk-toggle" type="checkbox"></th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Tipe</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Dibuat oleh</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Tanggal</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($materials as $material)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" class="bulk-checkbox" value="{{ $material->id }}">
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-slate-900">{{ $material->judul }}</p>
                                            <p class="text-sm text-slate-500">{{ Str::limit($material->deskripsi, 50) }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $material->kelas->nama ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $material->tipe === 'video' ? 'bg-blue-100 text-blue-700' : ($material->tipe === 'dokumen' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                                {{ ucfirst($material->tipe) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $material->kelas?->mentor?->name ?? 'Admin' }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $material->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <div class=\"flex justify-end gap-2\">
                                                <a href=\"{{ route('admin.materi.edit', $material) }}\" class=\"inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50\">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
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