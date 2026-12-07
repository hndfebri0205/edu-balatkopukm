<!-- Announcement File Viewer Modal -->
<div
    id="announcement-file-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="announcement-modal-title"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-950/80 p-3 sm:p-6 backdrop-blur-xs transition-opacity duration-200"
    onclick="handleAnnouncementModalBackdrop(event)"
>
    <div
        id="announcement-modal-container"
        class="relative flex w-full max-w-5xl max-h-[92vh] flex-col rounded-3xl border-2 border-slate-900 bg-white shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden"
    >
        <!-- Modal Topbar -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 bg-slate-50 px-4 sm:px-6 py-3.5 sm:py-4">
            <div class="flex min-w-0 items-center gap-2.5">
                <span
                    id="announcement-modal-badge"
                    class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] shrink-0"
                >
                    Pratinjau File
                </span>
                <div class="min-w-0">
                    <h3
                        id="announcement-modal-title"
                        class="truncate text-sm sm:text-base font-black text-slate-900 max-w-xs sm:max-w-md md:max-w-lg"
                    >
                        Pengumuman
                    </h3>
                    <p
                        id="announcement-modal-filename"
                        class="truncate text-[11px] font-bold text-slate-500 max-w-xs sm:max-w-md"
                    ></p>
                </div>
            </div>

            <!-- Header Action Controls -->
            <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                <!-- Zoom Toggle (Shown only for images) -->
                <button
                    id="announcement-modal-zoom-btn"
                    type="button"
                    onclick="toggleAnnouncementImageZoom()"
                    class="hidden items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-amber-200 hover:bg-amber-300 px-2.5 sm:px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all cursor-pointer"
                    title="Ubah perbesaran gambar (Pas Layar / Ukuran Asli)"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        <line x1="11" y1="8" x2="11" y2="14"></line>
                        <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                    <span id="announcement-modal-zoom-text" class="hidden sm:inline">Perbesar 100%</span>
                </button>

                <!-- Open in New Tab -->
                <a
                    id="announcement-modal-tab-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-100 hover:bg-sky-200 px-3 py-1.5 text-xs font-black text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all"
                    title="Buka file di tab browser baru"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>Tab Baru</span>
                </a>

                <!-- Download -->
                <a
                    id="announcement-modal-download-link"
                    href="#"
                    class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-emerald-300 hover:bg-emerald-400 px-3 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all"
                    title="Unduh file ke perangkat"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Unduh</span>
                </a>

                <!-- Close Button -->
                <button
                    type="button"
                    onclick="closeAnnouncementModal()"
                    class="inline-flex size-8 items-center justify-center rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer"
                    aria-label="Tutup jendela pratinjau"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Modal Body Content -->
        <div id="announcement-modal-body" class="flex-1 overflow-auto bg-slate-100 p-3 sm:p-6 flex items-center justify-center min-h-[340px]">
            <!-- Image Viewer -->
            <div id="announcement-modal-image-wrapper" class="hidden w-full flex items-center justify-center overflow-auto max-h-[72vh]">
                <img
                    id="announcement-modal-img"
                    src=""
                    alt="Pratinjau File Pengumuman"
                    class="max-h-[70vh] w-auto max-w-full rounded-2xl border-2 border-slate-900 bg-white object-contain shadow-[4px_4px_0px_0px_#0f172a] transition-all duration-200"
                >
            </div>

            <!-- PDF Viewer Iframe -->
            <div id="announcement-modal-pdf-wrapper" class="hidden w-full h-full flex flex-col items-center">
                <iframe
                    id="announcement-modal-iframe"
                    src=""
                    title="Penampil Dokumen PDF"
                    class="w-full h-[70vh] rounded-2xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a]"
                ></iframe>
            </div>

            <!-- Generic / Fallback Viewer -->
            <div id="announcement-modal-fallback-wrapper" class="hidden flex-col items-center justify-center text-center p-8 space-y-4">
                <div class="flex size-16 items-center justify-center rounded-2xl border-2 border-slate-900 bg-amber-300 shadow-[3px_3px_0px_0px_#0f172a]">
                    <svg class="size-8 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <h4 class="text-base font-black text-slate-900">Dokumen Berkas Siap Diunduh</h4>
                    <p class="mt-1 text-xs font-bold text-slate-600 max-w-md">Format berkas ini dapat dibuka secara optimal melalui aplikasi pengolah dokumen di perangkat Anda.</p>
                </div>
                <a
                    id="announcement-modal-fallback-btn"
                    href="#"
                    class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Unduh Berkas Sekarang</span>
                </a>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t-2 border-slate-900 bg-slate-50 px-4 sm:px-6 py-3">
            <span class="text-[11px] font-bold text-slate-500 text-center sm:text-left">
                Gunakan tombol "Tab Baru" atau "Unduh" untuk melihat dokumen di jendela browser independen atau mencetak berkas.
            </span>
            <button
                type="button"
                onclick="closeAnnouncementModal()"
                class="rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-4 py-1.5 text-xs font-black text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all cursor-pointer"
            >
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    let isAnnouncementImageZoomed = false;

    window.openAnnouncementModal = function (fileUrl, fileType, title, downloadUrl, fileName) {
        const modal = document.getElementById('announcement-file-modal');
        if (!modal) return;

        const titleEl = document.getElementById('announcement-modal-title');
        const filenameEl = document.getElementById('announcement-modal-filename');
        const badgeEl = document.getElementById('announcement-modal-badge');
        const tabLink = document.getElementById('announcement-modal-tab-link');
        const downloadLink = document.getElementById('announcement-modal-download-link');
        const fallbackBtn = document.getElementById('announcement-modal-fallback-btn');
        const zoomBtn = document.getElementById('announcement-modal-zoom-btn');

        const imgWrapper = document.getElementById('announcement-modal-image-wrapper');
        const imgEl = document.getElementById('announcement-modal-img');
        const pdfWrapper = document.getElementById('announcement-modal-pdf-wrapper');
        const iframeEl = document.getElementById('announcement-modal-iframe');
        const fallbackWrapper = document.getElementById('announcement-modal-fallback-wrapper');

        // Reset zoom state
        isAnnouncementImageZoomed = false;
        resetAnnouncementImageZoom();

        // Populate header details
        if (titleEl) titleEl.textContent = title || 'Pengumuman';
        if (filenameEl) filenameEl.textContent = fileName || '';
        if (tabLink) tabLink.href = fileUrl;
        if (downloadLink) downloadLink.href = downloadUrl || fileUrl;
        if (fallbackBtn) fallbackBtn.href = downloadUrl || fileUrl;

        // Reset visibility
        if (imgWrapper) imgWrapper.classList.add('hidden');
        if (pdfWrapper) pdfWrapper.classList.add('hidden');
        if (fallbackWrapper) fallbackWrapper.classList.add('hidden');
        if (zoomBtn) zoomBtn.classList.add('hidden');
        if (imgEl) imgEl.src = '';
        if (iframeEl) iframeEl.src = '';

        if (fileType === 'pdf') {
            if (badgeEl) {
                badgeEl.textContent = 'Dokumen PDF';
                badgeEl.className = 'rounded-full border-2 border-slate-900 bg-rose-200 px-3 py-0.5 text-xs font-black uppercase text-rose-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] shrink-0';
            }
            if (iframeEl) iframeEl.src = fileUrl;
            if (pdfWrapper) pdfWrapper.classList.remove('hidden');
        } else if (fileType === 'image') {
            if (badgeEl) {
                badgeEl.textContent = 'Gambar / Banner';
                badgeEl.className = 'rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] shrink-0';
            }
            if (imgEl) imgEl.src = fileUrl;
            if (imgWrapper) imgWrapper.classList.remove('hidden');
            if (zoomBtn) zoomBtn.classList.remove('hidden');
        } else {
            if (badgeEl) {
                badgeEl.textContent = 'Lampiran Berkas';
                badgeEl.className = 'rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] shrink-0';
            }
            if (fallbackWrapper) fallbackWrapper.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    window.closeAnnouncementModal = function () {
        const modal = document.getElementById('announcement-file-modal');
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';

        const imgEl = document.getElementById('announcement-modal-img');
        const iframeEl = document.getElementById('announcement-modal-iframe');
        if (imgEl) imgEl.src = '';
        if (iframeEl) iframeEl.src = '';
        resetAnnouncementImageZoom();
    };

    window.handleAnnouncementModalBackdrop = function (event) {
        const container = document.getElementById('announcement-modal-container');
        if (container && !container.contains(event.target)) {
            closeAnnouncementModal();
        }
    };

    window.toggleAnnouncementImageZoom = function () {
        const imgEl = document.getElementById('announcement-modal-img');
        const zoomText = document.getElementById('announcement-modal-zoom-text');
        if (!imgEl) return;

        isAnnouncementImageZoomed = !isAnnouncementImageZoomed;
        if (isAnnouncementImageZoomed) {
            imgEl.classList.remove('max-h-[70vh]', 'object-contain');
            imgEl.classList.add('max-h-none', 'w-full', 'object-cover');
            if (zoomText) zoomText.textContent = 'Pas Layar';
        } else {
            resetAnnouncementImageZoom();
        }
    };

    function resetAnnouncementImageZoom() {
        isAnnouncementImageZoomed = false;
        const imgEl = document.getElementById('announcement-modal-img');
        const zoomText = document.getElementById('announcement-modal-zoom-text');
        if (imgEl) {
            imgEl.classList.remove('max-h-none', 'w-full', 'object-cover');
            imgEl.classList.add('max-h-[70vh]', 'object-contain');
        }
        if (zoomText) zoomText.textContent = 'Perbesar 100%';
    }

    window.toggleAnnouncementInlineViewer = function (containerId, fileUrl) {
        const el = document.getElementById(containerId);
        if (!el) return;
        const iframe = document.getElementById('iframe-' + containerId);
        const btnText = document.getElementById('btn-text-' + containerId);
        const isHidden = el.classList.contains('hidden');

        if (isHidden) {
            if (iframe && !iframe.src && fileUrl) {
                iframe.src = fileUrl;
            }
            el.classList.remove('hidden');
            if (btnText) btnText.textContent = 'Tutup Dokumen';
        } else {
            el.classList.add('hidden');
            if (btnText) btnText.textContent = 'Baca di Sini';
        }
    };

    // Global Event Delegation for [data-announcement-modal-trigger]
    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-announcement-modal-trigger]');
        if (!trigger) return;

        event.preventDefault();
        event.stopPropagation();

        const { url, type, title, download, filename } = trigger.dataset;
        window.openAnnouncementModal(url, type, title, download, filename);
    });

    // Close on ESC key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.keyCode === 27) {
            closeAnnouncementModal();
        }
    });
</script>
