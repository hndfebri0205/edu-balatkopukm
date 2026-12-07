@props(['announcement'])

@if ($announcement->image_path)
    @php
        $isPdf = $announcement->isPdf();
        $isImage = $announcement->isImage();
        $fileName = $announcement->fileName();
        $fileExt = $announcement->fileExtension();
        $fileSize = $announcement->fileSizeFormatted();
        $fileViewUrl = route('pengumuman.file.show', $announcement);
        $fileDownloadUrl = route('pengumuman.file.download', $announcement);
        $fileType = $isPdf ? 'pdf' : ($isImage ? 'image' : 'file');
        $cardId = 'announcement-attachment-' . $announcement->id;
        $inlineViewerId = 'inline-viewer-' . $announcement->id;
    @endphp

    <div id="{{ $cardId }}" class="mt-3.5 w-full overflow-hidden rounded-2xl border-2 border-slate-900 bg-white p-3.5 sm:p-4 shadow-[3px_3px_0px_0px_#0f172a] transition-all">
        <!-- Attachment Header & Quick Action Row -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b-2 border-slate-100">
            <div class="flex min-w-0 items-center gap-2">
                @if ($isPdf)
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border-2 border-slate-900 bg-rose-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-rose-950 shadow-[1px_1px_0px_0px_#0f172a]">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        <span>PDF Dokumen</span>
                    </span>
                @elseif ($isImage)
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <span>{{ $fileExt ?: 'GAMBAR' }}</span>
                    </span>
                @else
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border-2 border-slate-900 bg-indigo-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span>{{ $fileExt ?: 'BERKAS' }}</span>
                    </span>
                @endif

                <div class="min-w-0 flex items-center gap-1.5">
                    <span class="truncate text-xs font-black text-slate-800 max-w-[140px] sm:max-w-xs" title="{{ $fileName }}">
                        {{ $fileName }}
                    </span>
                    @if ($fileSize)
                        <span class="shrink-0 text-[10px] font-bold text-slate-400">({{ $fileSize }})</span>
                    @endif
                </div>
            </div>

            <!-- Action Buttons Group -->
            <div class="flex flex-wrap items-center gap-2 self-end sm:self-auto">
                <button
                    type="button"
                    data-announcement-modal-trigger
                    data-url="{{ $fileViewUrl }}"
                    data-type="{{ $fileType }}"
                    data-title="{{ $announcement->judul }}"
                    data-download="{{ $fileDownloadUrl }}"
                    data-filename="{{ $fileName }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-amber-300 hover:bg-amber-400 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer"
                    title="Buka penampil file lengkap"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span>Lihat Isi File</span>
                </button>

                @if ($isPdf)
                    <button
                        type="button"
                        onclick="toggleAnnouncementInlineViewer('{{ $inlineViewerId }}', '{{ $fileViewUrl }}')"
                        class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-100 hover:bg-sky-200 px-3 py-1.5 text-xs font-black text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer"
                        title="Tampilkan / sembunyikan pembaca dokumen di halaman ini"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                        <span id="btn-text-{{ $inlineViewerId }}">Baca di Sini</span>
                    </button>
                @endif

                <a
                    href="{{ $fileViewUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-2.5 py-1.5 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all"
                    title="Buka file langsung di tab peramban baru"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>Tab Baru</span>
                </a>

                <a
                    href="{{ $fileDownloadUrl }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all"
                    title="Unduh file pengumuman ke perangkat"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Unduh</span>
                </a>
            </div>
        </div>

        <!-- In-Page Visual Container -->
        <div class="mt-3">
            @if ($isPdf)
                <!-- PDF Visual Card -->
                <div
                    data-announcement-modal-trigger
                    data-url="{{ $fileViewUrl }}"
                    data-type="pdf"
                    data-title="{{ $announcement->judul }}"
                    data-download="{{ $fileDownloadUrl }}"
                    data-filename="{{ $fileName }}"
                    class="group relative flex cursor-pointer items-center justify-between gap-4 rounded-xl border-2 border-dashed border-rose-300 bg-rose-50/70 p-4 transition-all hover:border-slate-900 hover:bg-rose-100/80"
                >
                    <div class="flex items-center gap-3.5">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-slate-900 bg-rose-400 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] group-hover:scale-105 transition-transform">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-black text-slate-900 group-hover:text-blue-700 transition-colors">
                                Dokumen PDF Terlampir
                            </p>
                            <p class="mt-0.5 text-[11px] font-bold text-slate-600">
                                Klik untuk membaca dokumen lengkap di penampil interaktif atau unduh berkas.
                            </p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1 rounded-lg border-2 border-slate-900 bg-white px-2.5 py-1 text-[11px] font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                        Buka Dokumen &rarr;
                    </span>
                </div>

                <!-- Collapsible In-Page PDF Reader -->
                <div id="{{ $inlineViewerId }}" class="hidden mt-3 pt-3 border-t-2 border-slate-200">
                    <div class="mb-2 flex items-center justify-between text-xs font-bold text-slate-600">
                        <span class="inline-flex items-center gap-1.5 font-black text-slate-900">
                            <span class="size-2 rounded-full bg-rose-500 animate-pulse"></span>
                            Penampil Dokumen Langsung (In-Page)
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ $fileViewUrl }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">
                                Buka di Tab Penuh &rarr;
                            </a>
                            <button
                                type="button"
                                onclick="toggleAnnouncementInlineViewer('{{ $inlineViewerId }}', '{{ $fileViewUrl }}')"
                                class="rounded-lg border border-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-0.5 text-[10px] font-black text-slate-800"
                            >
                                Sembunyikan
                            </button>
                        </div>
                    </div>
                    <iframe
                        id="iframe-{{ $inlineViewerId }}"
                        src=""
                        data-src="{{ $fileViewUrl }}"
                        title="Penampil PDF {{ $announcement->judul }}"
                        class="w-full h-96 sm:h-[480px] rounded-xl border-2 border-slate-900 bg-white shadow-[3px_3px_0px_0px_#0f172a]"
                        loading="lazy"
                    ></iframe>
                </div>
            @elseif ($isImage)
                <!-- Image Container with Click-to-Zoom -->
                <div
                    data-announcement-modal-trigger
                    data-url="{{ $fileViewUrl }}"
                    data-type="image"
                    data-title="{{ $announcement->judul }}"
                    data-download="{{ $fileDownloadUrl }}"
                    data-filename="{{ $fileName }}"
                    class="group relative flex cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-slate-900 bg-slate-900/5 transition-all hover:bg-slate-900/10"
                >
                    <img
                        src="{{ $fileViewUrl }}"
                        alt="Lampiran {{ $announcement->judul }}"
                        loading="lazy"
                        class="max-h-80 w-full object-contain p-1.5 transition-transform duration-200 group-hover:scale-[1.01]"
                    >
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-950/40 opacity-0 transition-opacity group-hover:opacity-100 p-4">
                        <span class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-900 bg-white px-4 py-2 text-xs font-black text-slate-900 shadow-[3px_3px_0px_0px_#0f172a]">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                <line x1="11" y1="8" x2="11" y2="14"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                            <span>Perbesar & Baca Isi Gambar</span>
                        </span>
                    </div>
                </div>
            @else
                <!-- Document / Other File Type Card -->
                <div class="flex items-center justify-between rounded-xl border-2 border-slate-900 bg-indigo-50/70 p-4">
                    <div class="flex items-center gap-3.5">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-slate-900 bg-indigo-300 text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-black text-slate-900">
                                Berkas Terlampir ({{ $fileExt ?: 'DOKUMEN' }})
                            </p>
                            <p class="mt-0.5 text-[11px] font-bold text-slate-600">
                                Berkas siap diunduh dan dibuka di aplikasi perangkat Anda.
                            </p>
                        </div>
                    </div>
                    <a
                        href="{{ $fileDownloadUrl }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-indigo-300 hover:bg-indigo-400 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all"
                    >
                        <span>Unduh File</span>
                        <span>&darr;</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
@endif
