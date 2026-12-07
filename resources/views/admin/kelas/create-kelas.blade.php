<x-layouts.app>
<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Header Card Claymorphic -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        <flux:icon name="pencil-square" class="size-3.5" />
                        <span>Admin · Kelas</span>
                    </div>
                    <h1 class="mt-2 text-2xl sm:text-3xl font-black text-slate-900">{{ $editingKelas ? 'Edit Pengaturan Kelas' : 'Buat Kelas Pembelajaran Baru' }}</h1>
                    <p class="mt-1 text-xs sm:text-sm font-bold text-slate-600">Konfigurasi info kelas, tentukan mentor, atur alur kurikulum pembelajaran, dan tetapkan peserta.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <flux:icon name="arrow-left" class="size-3.5" />
                        <span>Kembali ke Daftar Kelas</span>
                    </a>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a]">
            <div class="mb-6 flex items-center justify-between border-b-2 border-slate-900 pb-4">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ $editingKelas ? 'Form Edit Kelas' : 'Form Pembuatan Kelas' }}</h2>
                    <p class="text-xs font-bold text-slate-500">Lengkapi seluruh kolom di bawah ini secara teliti.</p>
                </div>
                @if ($editingKelas)
                    <a href="{{ route('admin.kelas.index') }}" class="rounded-xl border-2 border-slate-900 bg-rose-100 px-3 py-1.5 text-xs font-black text-rose-800 shadow-[2px_2px_0px_0px_#0f172a]">
                        Batal edit
                    </a>
                @endif
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
                    <p class="font-black uppercase tracking-wider">Periksa kembali data yang dimasukkan:</p>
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

                $learningFlow = array_replace([
                    'attendance' => true,
                    'pretest' => true,
                    'materials' => true,
                    'discussion' => true,
                    'posttest' => true,
                    'evaluation' => true,
                    'assignment' => true,
                ], old('learning_flow', $editingKelas?->learning_flow ?? []));
            @endphp

            <form method="POST" action="{{ $editingKelas ? route('admin.kelas.update', $editingKelas) : route('admin.kelas.store') }}" class="grid gap-5 md:grid-cols-2">
                @csrf
                @if ($editingKelas)
                    @method('PUT')
                @endif

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Pilih Program</span>
                    <select name="program_id" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                        <option value="">-- Pilih Program Pelatihan --</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id', $editingKelas?->program_id) == $program->id)>{{ $program->nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Nama Kelas</span>
                    <input name="nama" value="{{ old('nama', $editingKelas?->nama) }}" placeholder="Contoh: Digital Marketing untuk UMKM Batch 1" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                </label>

                @if ($editingKelas)
                    <label class="block md:col-span-2">
                        <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Kode Kelas (Otomatis)</span>
                        <input value="{{ $editingKelas->kode_kelas }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-200 px-4 py-2.5 text-sm font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a]" readonly>
                    </label>
                @endif

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Deskripsi Kelas</span>
                    <textarea name="deskripsi" rows="3" placeholder="Jelaskan gambaran umum, target capaian, dan sasaran peserta kelas ini..." class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">{{ old('deskripsi', $editingKelas?->deskripsi) }}</textarea>
                </label>

                <!-- Box Alur Pembelajaran Claymorphic -->
                <div class="block md:col-span-2 rounded-3xl border-2 border-slate-900 bg-sky-50 p-5 sm:p-6 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between border-b-2 border-slate-900/10 pb-3">
                        <div>
                            <span class="text-sm font-black uppercase tracking-wider text-slate-900">Alur Pembelajaran Peserta</span>
                            <p class="mt-0.5 text-xs font-bold text-slate-600">Matikan langkah yang tidak dipakai. Langkah yang dimatikan akan dilewati otomatis oleh peserta.</p>
                        </div>
                        <span class="rounded-full border border-slate-900 bg-white px-3 py-1 text-[11px] font-black text-blue-900">
                            Urutan: Presensi → Pretest → Materi → Diskusi → Posttest → Evaluasi → Tugas
                        </span>
                    </div>

                    <div class="mt-4 grid gap-3 lg:grid-cols-2">
                        @foreach ([
                            'attendance' => ['label' => 'Wajib presensi', 'description' => 'Peserta harus presensi terlebih dahulu sebelum membuka pretest.'],
                            'pretest' => ['label' => 'Wajib pretest', 'description' => 'Pretest harus selesai untuk membuka materi pembelajaran mandiri.'],
                            'materials' => ['label' => 'Wajib materi', 'description' => 'Materi harus dibuka/dibaca/diunduh agar diskusi terbuka.'],
                            'discussion' => ['label' => 'Wajib diskusi', 'description' => 'Diskusi harus dibuka agar evaluasi terbuka.'],
                            'posttest' => ['label' => 'Wajib posttest', 'description' => 'Posttest harus selesai sebelum evaluasi.'],
                            'evaluation' => ['label' => 'Wajib evaluasi', 'description' => 'Evaluasi harus dikirim untuk membuka tugas.'],
                            'assignment' => ['label' => 'Wajib tugas', 'description' => 'Tugas harus dikumpulkan setelah evaluasi selesai.'],
                        ] as $key => $setting)
                            <label class="flex items-start gap-3 rounded-2xl border-2 border-slate-900 bg-white p-3.5 shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer hover:bg-slate-50 transition-colors">
                                <input type="hidden" name="learning_flow[{{ $key }}]" value="0">
                                <input type="checkbox" name="learning_flow[{{ $key }}]" value="1" @checked($learningFlow[$key] ?? true) class="mt-1 size-4 rounded-md border-2 border-slate-900 text-blue-600 accent-blue-600 focus:ring-0">
                                <div>
                                    <span class="block text-xs font-black text-slate-900 uppercase">{{ $setting['label'] }}</span>
                                    <span class="block text-[11px] font-bold text-slate-600">{{ $setting['description'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="block">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Pilih Mentor</span>
                    <select name="mentor_id" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                        <option value="">-- Pilih Mentor Pengampu --</option>
                        @foreach ($mentors as $mentor)
                            <option value="{{ $mentor->id }}" @selected(old('mentor_id', $editingKelas?->mentor_id) == $mentor->id)>{{ $mentor->name }}</option>
                        @endforeach
                    </select>
                    @if ($editingKelas?->mentor)
                        <p class="mt-1.5 text-xs font-bold text-slate-600">Mentor saat ini: <span class="font-black text-blue-700">{{ $editingKelas->mentor->name }}</span>.</p>
                    @endif
                </label>

                <label class="block">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Status Kelas</span>
                    <select name="status" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                        @foreach (['draft' => 'Draft (Persiapan)', 'aktif' => 'Aktif (Berjalan)', 'selesai' => 'Selesai (Arsip)'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $editingKelas?->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Tanggal Mulai</span>
                    <input type="date" name="mulai" value="{{ old('mulai', optional($editingKelas?->mulai)->format('Y-m-d')) }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                </label>

                <label class="block">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Tanggal Selesai</span>
                    <input type="date" name="selesai" value="{{ old('selesai', optional($editingKelas?->selesai)->format('Y-m-d')) }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                </label>

                <label class="block">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Kapasitas Maksimal Peserta</span>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', $editingKelas?->kapasitas ?? 30) }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                </label>

                <!-- Box Kelola Peserta -->
                <div class="block md:col-span-2 rounded-3xl border-2 border-slate-900 bg-slate-50 p-5 sm:p-6 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-sm font-black uppercase tracking-wider text-slate-900">Kelola Peserta Kelas (Pilih Manual)</span>
                    <p class="mt-0.5 text-xs font-bold text-slate-600">Centang peserta yang akan dimasukkan ke kelas ini. Hilangkan centang jika ingin mengeluarkan peserta dari kelas.</p>

                    <div class="mt-3">
                        <input
                            type="search"
                            data-peserta-search
                            placeholder="Ketik untuk mencari nama atau email peserta..."
                            class="w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden"
                        >
                    </div>

                    <div class="mt-3 max-h-64 space-y-2.5 overflow-y-auto rounded-2xl border-2 border-slate-900 bg-white p-3.5 shadow-inner">
                        @foreach ($pesertas as $peserta)
                            <label
                                data-peserta-item
                                data-search="{{ strtolower($peserta->name.' '.$peserta->email) }}"
                                class="flex items-center gap-3 rounded-xl border-2 border-slate-900 p-2.5 cursor-pointer transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    name="peserta_ids[]"
                                    value="{{ $peserta->id }}"
                                    @checked(in_array($peserta->id, $selectedPesertaIds, true))
                                    class="peer sr-only"
                                >
                                <span class="flex size-5 shrink-0 items-center justify-center rounded-lg border-2 border-slate-900 bg-white text-transparent transition-colors peer-checked:bg-emerald-400 peer-checked:text-slate-950">
                                    <flux:icon name="check" class="size-3.5 stroke-[3]" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <span class="block text-xs font-black text-slate-900 truncate">{{ $peserta->name }}</span>
                                    <span class="block text-[11px] font-bold text-slate-500 truncate">{{ $peserta->email }}</span>
                                </div>
                            </label>
                        @endforeach

                        <p data-peserta-empty class="hidden py-4 text-center text-xs font-bold text-slate-500">Tidak ada peserta yang cocok dengan pencarian.</p>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.kelas.index') }}" class="rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-5 py-3 text-xs font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a]">
                        Batal
                    </a>
                    <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        {{ $editingKelas ? 'Simpan Perubahan Kelas' : 'Buat Kelas Sekarang' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Script Search Peserta --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.querySelector('[data-peserta-search]');
                const pesertaItems = Array.from(document.querySelectorAll('[data-peserta-item]'));
                const emptyState = document.querySelector('[data-peserta-empty]');

                const toggleCheckedStyle = function (item, checkbox) {
                    if (checkbox.checked) {
                        item.classList.remove('bg-white');
                        item.classList.add('bg-emerald-50');
                    } else {
                        item.classList.remove('bg-emerald-50');
                        item.classList.add('bg-white');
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
    </div>
</div>
</x-layouts.app>
