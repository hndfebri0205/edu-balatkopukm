<x-layouts.app>
<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Header Banner Claymorphic Blue -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
            <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
            <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="megaphone" class="size-3.5" />
                        <span>Admin · Siaran Info</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Pengumuman Global</h1>
                    <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                        Kirimkan info penting, jadwal pelatihan, sertifikat, atau pembaruan sistem ke seluruh user, mentor, atau peserta tertentu.
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white/90 hover:bg-white px-5 py-3 text-xs font-black text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <span>Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
                <p class="font-black uppercase tracking-wider">Periksa kembali form berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card Claymorphic -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a]">
            <div class="mb-6 flex items-center justify-between border-b-2 border-slate-900 pb-4">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ $editingAnnouncement ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}</h2>
                    <p class="text-xs font-bold text-slate-500">Tuliskan pesan yang jelas dan informatif untuk target penerima.</p>
                </div>
                @if ($editingAnnouncement)
                    <a href="{{ route('admin.pengumuman.index') }}" class="rounded-xl border-2 border-slate-900 bg-rose-100 px-3 py-1.5 text-xs font-black text-rose-800 shadow-[2px_2px_0px_0px_#0f172a]">
                        Batal edit
                    </a>
                @endif
            </div>

            @php
                $selectedUserIds = collect(old('user_ids', $editingAnnouncement?->targetedUsers?->pluck('id')->all() ?? []))
                    ->map(fn ($id) => (int) $id)
                    ->all();
            @endphp

            <form method="POST" enctype="multipart/form-data" action="{{ $editingAnnouncement ? route('admin.pengumuman.update', $editingAnnouncement) : route('admin.pengumuman.store') }}" class="grid gap-5 md:grid-cols-2">
                @csrf
                @if ($editingAnnouncement)
                    @method('PUT')
                @endif

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Judul Pengumuman</span>
                    <input name="judul" value="{{ old('judul', $editingAnnouncement?->judul) }}" placeholder="Contoh: Jadwal Pembekalan Magang & Pembagian Kelas" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                </label>

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Isi Pesan</span>
                    <textarea name="isi" rows="5" placeholder="Tuliskan detail pengumuman secara lengkap..." class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>{{ old('isi', $editingAnnouncement?->isi) }}</textarea>
                </label>

                <label class="block md:col-span-2">
                    <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Target Penerima Utama</span>
                    <select name="target" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                        @foreach (['all' => 'Semua Pengguna (Umum)', 'admin' => 'Admin Saja', 'mentor' => 'Mentor Saja', 'peserta' => 'Peserta Saja'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('target', $editingAnnouncement?->target ?? 'all') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="block md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Lampiran File / Banner Gambar (Opsional)</label>
                    <input type="file" name="image" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] file:mr-3 file:rounded-xl file:border-2 file:border-slate-900 file:bg-blue-600 file:px-3 file:py-1 file:text-xs file:font-black file:text-white file:shadow-[1.5px_1.5px_0px_0px_#0f172a] hover:file:bg-blue-500">
                    <p class="mt-1 text-[11px] font-bold text-slate-500">Maksimal 15MB, format JPG / PNG / WEBP, Dokumen PDF, Word, Excel, PPT atau Berkas.</p>
                    @if ($editingAnnouncement?->image_path)
                        <div class="mt-3 flex items-center justify-between rounded-xl border-2 border-slate-900 bg-sky-50 p-3 shadow-[2px_2px_0px_0px_#0f172a]">
                            <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
                                <span class="rounded-lg border border-slate-900 bg-white px-2 py-0.5 text-[10px] font-black uppercase">
                                    {{ $editingAnnouncement->fileExtension() ?: 'FILE' }}
                                </span>
                                <span class="truncate max-w-xs">{{ $editingAnnouncement->fileName() }}</span>
                            </div>
                            <button
                                type="button"
                                data-announcement-modal-trigger
                                data-url="{{ route('pengumuman.file.show', $editingAnnouncement) }}"
                                data-type="{{ $editingAnnouncement->isPdf() ? 'pdf' : ($editingAnnouncement->isImage() ? 'image' : 'file') }}"
                                data-title="{{ $editingAnnouncement->judul }}"
                                data-download="{{ route('pengumuman.file.download', $editingAnnouncement) }}"
                                data-filename="{{ $editingAnnouncement->fileName() }}"
                                class="rounded-lg border-2 border-slate-900 bg-amber-300 hover:bg-amber-400 px-2.5 py-1 text-[11px] font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] cursor-pointer"
                            >
                                Lihat File
                            </button>
                        </div>
                    @endif
                </div>

                <div class="block md:col-span-2 rounded-3xl border-2 border-slate-900 bg-sky-50/70 p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-900">Pilih User Spesifik (Hak Akses Khusus)</span>
                    <p class="mt-0.5 text-xs font-bold text-slate-600">Jika user dipilih di bawah, pengumuman HANYA dapat diakses oleh user-user tersebut. Kosongkan jika ingin menyiarkan ke semua sesuai target grup.</p>
                    <input
                        type="search"
                        data-user-search
                        placeholder="Ketik untuk mencari user berdasarkan nama atau email..."
                        class="mt-3 w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden"
                    >
                    <div class="mt-3 max-h-64 space-y-2.5 overflow-y-auto rounded-2xl border-2 border-slate-900 bg-white p-3.5 shadow-inner">
                        @foreach ($users as $user)
                            <label
                                data-user-item
                                data-search="{{ strtolower($user->name.' '.$user->email) }}"
                                class="flex items-center gap-3 rounded-xl border-2 border-slate-900 p-2.5 cursor-pointer transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    name="user_ids[]"
                                    value="{{ $user->id }}"
                                    @checked(in_array($user->id, $selectedUserIds, true))
                                    class="peer sr-only"
                                >
                                <span class="flex size-5 shrink-0 items-center justify-center rounded-lg border-2 border-slate-900 bg-white text-transparent transition-colors peer-checked:bg-emerald-400 peer-checked:text-slate-950">
                                    <flux:icon name="check" class="size-3.5 stroke-[3]" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <span class="block text-xs font-black text-slate-900 truncate">{{ $user->name }}</span>
                                    <span class="block text-[11px] font-bold text-slate-500 truncate">{{ $user->email }} · {{ ucfirst($user->role ?? 'user') }}</span>
                                </div>
                            </label>
                        @endforeach

                        <p data-user-empty class="hidden py-4 text-center text-xs font-bold text-slate-500">User tidak ditemukan untuk kata kunci tersebut.</p>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                    <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        {{ $editingAnnouncement ? 'Simpan Perubahan Pengumuman' : 'Kirim Pengumuman Sekarang' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- History Card Claymorphic -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
            <div class="flex items-center justify-between border-b-2 border-slate-900 bg-slate-50 px-6 py-5">
                <div>
                    <h2 class="text-lg font-black text-slate-900">Riwayat Pengumuman</h2>
                    <p class="text-xs font-bold text-slate-500">Daftar semua siaran yang telah dipublikasikan</p>
                </div>
                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    {{ $announcements->count() }} Pengumuman
                </span>
            </div>
            <div class="divide-y-2 divide-slate-100">
                @forelse ($announcements as $announcement)
                    <div class="p-6 hover:bg-sky-50/40 transition-colors">
                        <div class="flex flex-col gap-4">
                            <!-- Card Header: Title, Badges, and Action Buttons -->
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg font-black text-slate-900 break-words">{{ $announcement->judul }}</h3>
                                        @if ($announcement->targetedUsers->isNotEmpty())
                                            <span class="rounded-full border-2 border-slate-900 bg-emerald-200 px-2.5 py-0.5 text-[10px] font-black text-emerald-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                                Spesifik ({{ $announcement->targetedUsers->count() }} user)
                                            </span>
                                        @else
                                            <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black text-sky-950 shadow-[1px_1px_0px_0px_#0f172a]">
                                                Target: {{ ucfirst($announcement->target) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-500">
                                        <span>Diumumkan oleh: <strong class="text-slate-800">{{ $announcement->creator?->name ?? 'Admin' }}</strong></span>
                                        <span>&bull;</span>
                                        <span>{{ $announcement->published_at?->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex shrink-0 items-center gap-2 self-start">
                                    <a href="{{ route('admin.pengumuman.index', ['edit' => $announcement->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                        <flux:icon name="pencil-square" class="size-3.5" />
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-3.5 py-1.5 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all cursor-pointer">
                                            <flux:icon name="trash" class="size-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Content Text -->
                            <p class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700 whitespace-pre-line">{{ $announcement->isi }}</p>

                            <!-- Attachment Component -->
                            <x-announcement-attachment :announcement="$announcement" />

                            @if ($announcement->targetedUsers->isNotEmpty())
                                @php
                                    $targetedUserNames = $announcement->targetedUsers->take(5)->pluck('name')->implode(', ');
                                    $targetedUserSuffix = $announcement->targetedUsers->count() > 5 ? ', dan lainnya' : '';
                                @endphp
                                <p class="text-xs font-bold text-slate-500 pt-1">
                                    Penerima: {{ $targetedUserNames }}{{ $targetedUserSuffix }}
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm font-bold text-slate-500">
                        Belum ada riwayat pengumuman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('[data-user-search]');
        const userItems = Array.from(document.querySelectorAll('[data-user-item]'));
        const emptyState = document.querySelector('[data-user-empty]');

        const applyCheckedStyle = function (item, checkbox) {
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

            userItems.forEach(function (item) {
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

        userItems.forEach(function (item) {
            const checkbox = item.querySelector('input[type="checkbox"]');
            if (!checkbox) {
                return;
            }

            applyCheckedStyle(item, checkbox);
            checkbox.addEventListener('change', function () {
                applyCheckedStyle(item, checkbox);
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applySearch);
            applySearch();
        }
    });
</script>
<x-announcement-modal />
</x-layouts.app>
