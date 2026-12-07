<x-layouts.app>
<div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
    <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] mb-2">
                    Pengumuman Global & Mentor
                </span>
                <h1 class="text-3xl font-black text-slate-900">Pengumuman Mentor</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 mt-1">Kirim informasi dan pengumuman untuk seluruh peserta kelas.</p>
            </div>
            <a href="{{ route('mentor.dashboard') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50 transition">
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Buat Pengumuman -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ $editingAnnouncement ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}</h2>
                    <p class="text-xs font-medium text-slate-500">Kirim informasi tentang tugas, modul materi, atau jadwal webinar.</p>
                </div>
                @if ($editingAnnouncement)
                    <a href="{{ route('mentor.pengumuman.index') }}" class="text-xs font-black text-blue-600 hover:underline">Batal edit</a>
                @endif
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ $editingAnnouncement ? route('mentor.pengumuman.update', $editingAnnouncement) : route('mentor.pengumuman.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                @if ($editingAnnouncement)
                    @method('PUT')
                @endif

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Judul Pengumuman</label>
                    <input name="judul" value="{{ old('judul', $editingAnnouncement?->judul) }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Masukkan judul..." required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Isi Pengumuman</label>
                    <textarea name="isi" rows="4" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 text-sm font-semibold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Tuliskan detail pengumuman..." required>{{ old('isi', $editingAnnouncement?->isi) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Target Pengumuman</label>
                    <select name="target" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                        @foreach (['all' => 'Semua User', 'peserta' => 'Peserta Saja', 'mentor' => 'Mentor'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('target', $editingAnnouncement?->target ?? 'all') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Lampiran File / Banner Gambar (Opsional)</label>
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

                <div class="md:col-span-2 flex justify-end pt-2">
                    <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        {{ $editingAnnouncement ? 'Perbarui Pengumuman' : 'Kirim Pengumuman' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Riwayat Pengumuman -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-black text-slate-900">Riwayat Pengumuman</h2>
                <span class="rounded-full border-2 border-slate-900 bg-sky-100 px-3 py-1 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    {{ $announcements->count() }} Terkirim
                </span>
            </div>

            <div class="space-y-4">
                @forelse ($announcements as $announcement)
                    <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                        <div class="flex flex-col gap-4">
                            <!-- Header Row: Title, Badges, and Action Buttons -->
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base sm:text-lg font-black text-slate-900 break-words">{{ $announcement->judul }}</h3>
                                        <span class="rounded-full border border-slate-900 bg-emerald-200 px-2.5 py-0.5 font-bold text-slate-900 text-[10px]">Target: {{ ucfirst($announcement->target) }}</span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-500">
                                        <span>Oleh: <strong class="text-slate-800">{{ $announcement->creator?->name ?? 'Admin' }}</strong></span>
                                        <span>&bull;</span>
                                        <span>{{ $announcement->published_at?->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-2 self-start">
                                    <a href="{{ route('mentor.pengumuman.index', ['edit' => $announcement->id]) }}" class="rounded-xl border-2 border-slate-900 bg-sky-300 hover:bg-sky-200 px-3 py-1.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] transition-all">Edit</a>
                                    <form method="POST" action="{{ route('mentor.pengumuman.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-rose-400 hover:bg-rose-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] transition-all cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                                @if ((int) $announcement->created_by === (int) auth()->id())
                                    <div class="flex shrink-0 items-center gap-2 self-start">
                                        <a href="{{ route('mentor.pengumuman.index', ['edit' => $announcement->id]) }}" class="rounded-xl border-2 border-slate-900 bg-sky-300 hover:bg-sky-200 px-3 py-1.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] transition-all">Edit</a>
                                        <form method="POST" action="{{ route('mentor.pengumuman.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border-2 border-slate-900 bg-rose-400 hover:bg-rose-300 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] transition-all cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <p class="text-xs sm:text-sm font-medium text-slate-700 leading-relaxed whitespace-pre-line">{{ $announcement->isi }}</p>

                            <x-announcement-attachment :announcement="$announcement" />
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center text-sm font-bold text-slate-400">
                        Belum ada pengumuman yang dibuat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<x-announcement-modal />
</x-layouts.app>
