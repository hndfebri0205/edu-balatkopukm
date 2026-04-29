<x-layouts.app>
<div class="min-h-screen bg-slate-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Admin</p>
                <h1 class="text-3xl font-bold text-slate-900">Manajemen Kelas</h1>
                <p class="mt-2 text-slate-600">Buat kelas, tentukan mentor, tambah peserta, dan atur jadwal.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali ke Dashboard</a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
        @endif

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">{{ $editingKelas ? 'Edit Kelas' : 'Buat Kelas' }}</h2>
                    <p class="text-sm text-slate-500">Form ini juga untuk menetapkan mentor dan peserta kelas.</p>
                </div>
                @if ($editingKelas)
                    <a href="{{ route('admin.kelas.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Batal edit</a>
                @endif
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali form berikut:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $selectedPesertaIds = collect(old('peserta_ids', $editingKelas?->enrollments?->pluck('peserta_id')->all() ?? []))
                    ->map(fn ($id) => (int) $id)
                    ->all();
            @endphp

            <form method="POST" action="{{ $editingKelas ? route('admin.kelas.update', $editingKelas) : route('admin.kelas.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                @if ($editingKelas)
                    @method('PUT')
                @endif

                <label class="block md:col-span-2">
                    <span class="text-sm font-medium text-slate-700">Program</span>
                    <select name="program_id" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" required>
                        <option value="">Pilih program</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id', $editingKelas?->program_id) == $program->id)>{{ $program->nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block md:col-span-2">
                    <span class="text-sm font-medium text-slate-700">Nama Kelas</span>
                    <input name="nama" value="{{ old('nama', $editingKelas?->nama) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" required>
                </label>

                @if ($editingKelas)
                    <label class="block md:col-span-2">
                        <span class="text-sm font-medium text-slate-700">Kode Kelas</span>
                        <input value="{{ $editingKelas->kode_kelas }}" class="mt-1 w-full rounded-none border border-slate-300 bg-slate-100 px-3 py-2 text-slate-900" readonly>
                    </label>
                @endif

                <label class="block md:col-span-2">
                    <span class="text-sm font-medium text-slate-700">Deskripsi</span>
                    <textarea name="deskripsi" rows="3" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">{{ old('deskripsi', $editingKelas?->deskripsi) }}</textarea>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Hari Jadwal</span>
                    <select name="jadwal_hari" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                        <option value="">Pilih hari</option>
                        @foreach ([
                            'senin' => 'Senin',
                            'selasa' => 'Selasa',
                            'rabu' => 'Rabu',
                            'kamis' => 'Kamis',
                            'jumat' => 'Jumat',
                            'sabtu' => 'Sabtu',
                            'minggu' => 'Minggu',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('jadwal_hari', $editingKelas?->jadwal_hari) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Contoh: Kamis jika kelas dimulai setiap hari Kamis.</p>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Jam Jadwal</span>
                    <input type="time" name="jadwal_jam" value="{{ old('jadwal_jam', $editingKelas?->jadwal_jam ? \Illuminate\Support\Carbon::parse($editingKelas->jadwal_jam)->format('H:i') : null) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                    <p class="mt-2 text-xs text-slate-500">Contoh: 09:00.</p>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Mentor</span>
                    <select name="mentor_id" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" required>
                        <option value="">Pilih mentor</option>
                        @foreach ($mentors as $mentor)
                            <option value="{{ $mentor->id }}" @selected(old('mentor_id', $editingKelas?->mentor_id) == $mentor->id)>{{ $mentor->name }}</option>
                        @endforeach
                    </select>
                    @if ($editingKelas?->mentor)
                        <p class="mt-2 text-xs text-slate-500">Mentor saat ini: <span class="font-semibold text-slate-700">{{ $editingKelas->mentor->name }}</span>. Pilih mentor lain jika ingin mengganti.</p>
                    @endif
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Status</span>
                    <select name="status" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" required>
                        @foreach (['draft' => 'Draft', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $editingKelas?->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Mulai</span>
                    <input type="date" name="mulai" value="{{ old('mulai', optional($editingKelas?->mulai)->format('Y-m-d')) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Selesai</span>
                    <input type="date" name="selesai" value="{{ old('selesai', optional($editingKelas?->selesai)->format('Y-m-d')) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Kapasitas</span>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', $editingKelas?->kapasitas ?? 30) }}" class="mt-1 w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" required>
                </label>

                <div class="block md:col-span-2">
                    <span class="text-sm font-medium text-slate-700">Kelola Peserta Kelas (Tambah / Hapus Manual)</span>
                    <p class="mt-1 text-xs text-slate-500">Centang peserta yang harus terdaftar pada kelas ini. Hilangkan centang untuk menghapus dari kelas.</p>

                    <div class="mt-3">
                        <input
                            type="search"
                            data-peserta-search
                            placeholder="Cari nama atau email peserta..."
                            class="w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        >
                    </div>

                    <div class="mt-2 max-h-64 space-y-2 overflow-y-auto rounded-none border border-slate-300 bg-white p-3">
                        @foreach ($pesertas as $peserta)
                            <label
                                data-peserta-item
                                data-search="{{ strtolower($peserta->name.' '.$peserta->email) }}"
                                class="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-3 border px-3 py-3 transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    name="peserta_ids[]"
                                    value="{{ $peserta->id }}"
                                    @checked(in_array($peserta->id, $selectedPesertaIds, true))
                                    class="peer sr-only"
                                >
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-none border border-rose-500 bg-white text-transparent transition-colors peer-checked:border-emerald-600 peer-checked:bg-white peer-checked:text-emerald-600 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-400 peer-focus-visible:ring-offset-2">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.42 0l-3.25-3.25a1 1 0 111.414-1.42l2.543 2.544 6.543-6.544a1 1 0 011.42 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-medium text-slate-800">{{ $peserta->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $peserta->email }}</span>
                                </span>
                            </label>
                        @endforeach

                        <p data-peserta-empty class="hidden py-2 text-sm text-slate-500">Peserta tidak ditemukan untuk kata kunci tersebut.</p>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">{{ $editingKelas ? 'Update Kelas' : 'Simpan Kelas' }}</button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 p-6">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Daftar Kelas</h2>
                <span class="text-sm text-slate-500">{{ $kelasList->count() }} kelas</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($kelasList as $kelas)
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
                        <div class="relative h-36 w-full bg-gradient-to-br {{ $bgClass }}">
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
                                    <span class="line-clamp-2">{{ $kelas->program->nama ?? 'Program Terhapus' }}</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>Mentor: {{ $kelas->mentor->name ?? '-' }}</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                    </svg>
                                    <span>{{ $kelas->kode_kelas }} ({{ $kelas->enrollments->count() }}/{{ $kelas->kapasitas }})</span>
                                </div>
                            </div>

                            <div class="mt-auto flex flex-col gap-4">
                                <div class="flex flex-col gap-2">
                                    <a href="{{ route('admin.kelas.index', ['edit' => $kelas->id]) }}" class="flex w-full items-center justify-center rounded-sm bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                                        Edit Kelas
                                    </a>
                                    <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini?')" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center justify-center rounded-sm border border-red-600 px-4 py-2 font-semibold text-red-600 transition hover:bg-red-50">
                                            Hapus Kelas
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('[data-peserta-search]');
        const pesertaItems = Array.from(document.querySelectorAll('[data-peserta-item]'));
        const emptyState = document.querySelector('[data-peserta-empty]');

        const toggleCheckedStyle = function (item, checkbox) {
            if (checkbox.checked) {
                item.classList.remove('border-rose-300');
                item.classList.add('border-emerald-400');
            } else {
                item.classList.remove('border-emerald-400');
                item.classList.add('border-rose-300');
            }
        };

        const applySearch = function () {
            const keyword = (searchInput?.value ?? '').toLowerCase().trim();
            let visibleCount = 0;

            pesertaItems.forEach(function (item) {
                const haystack = item.getAttribute('data-search') ?? '';
                const isVisible = keyword === '' || haystack.includes(keyword);

                item.classList.toggle('hidden', !isVisible);
                if (isVisible) {
                    visibleCount++;
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        pesertaItems.forEach(function (item) {
            const checkbox = item.querySelector('input[type="checkbox"]');
            if (!checkbox) {
                return;
            }

            toggleCheckedStyle(item, checkbox);
            checkbox.addEventListener('change', function () {
                toggleCheckedStyle(item, checkbox);
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applySearch);
            applySearch();
        }
    });
</script>
</x-layouts.app>