<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        @include('partials.head')
        <!-- Landing Page Fonts: Anton (Bold condensed), Plus Jakarta Sans, Caveat -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Anton&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Caveat:wght@700&display=swap" rel="stylesheet">
        <style>
            [x-cloak] {
                display: none !important;
            }
            a[href], button, summary, select, label[for], [role="button"], [role="tab"], [role="switch"] {
                cursor: pointer;
            }
            :disabled, [disabled], [aria-disabled="true"] {
                cursor: not-allowed;
            }
            .font-heading {
                font-family: 'Anton', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                letter-spacing: 0.03em;
            }
            .font-hand {
                font-family: 'Caveat', cursive;
            }
            .highlight-marker {
                background-color: #FFCA00;
                color: #0B1754;
                padding: 0.1em 0.35em;
                border-radius: 0.35rem;
                display: inline-block;
                transform: rotate(-1.5deg);
            }
            .bg-grid-pattern {
                background-image: linear-gradient(to right, rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                                  linear-gradient(to bottom, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
                background-size: 32px 32px;
            }
            /* Custom subtle scrollbar for aside on small laptop screens */
            .aside-scroll::-webkit-scrollbar {
                width: 6px;
            }
            .aside-scroll::-webkit-scrollbar-track {
                background: rgba(11, 23, 84, 0.4);
            }
            .aside-scroll::-webkit-scrollbar-thumb {
                background: rgba(255, 202, 0, 0.4);
                border-radius: 9999px;
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#F0F5FF] text-slate-900 font-sans antialiased selection:bg-[#FFCA00] selection:text-[#0E2285]">
        <div class="grid min-h-screen lg:grid-cols-12">
            
            <!-- LEFT ASIDE: Brand Hero & Showcase (Landing Page Aesthetic + Dashboard Clay Accent) -->
            <aside class="aside-scroll relative hidden overflow-y-auto bg-gradient-to-br from-[#0A34C6] via-[#0E2285] to-[#0B1754] text-white lg:flex lg:flex-col justify-between p-8 xl:p-12 lg:col-span-5 xl:col-span-6 border-r-2 border-slate-900">
                <!-- Subtle grid overlay -->
                <div class="pointer-events-none absolute inset-0 bg-grid-pattern" aria-hidden="true"></div>

                <!-- Floating Claymorphic Decorative Blobs & Shapes -->
                <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <div class="absolute -top-16 -left-16 h-72 w-72 rounded-full bg-blue-500/25 blur-3xl"></div>
                    <div class="absolute top-1/3 -right-20 h-64 w-64 rounded-full bg-cyan-400/20 blur-2xl"></div>
                    <div class="absolute bottom-10 left-10 h-32 w-32 rounded-3xl border-2 border-white/10 bg-white/5 rotate-12 blur-xs"></div>
                    <div class="absolute top-20 right-16 h-16 w-16 rounded-2xl border-2 border-white/10 bg-[#FFCA00]/10 -rotate-12"></div>
                </div>

                <!-- Header Brand & Back to Home Link -->
                <div class="relative z-10 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="group flex items-center gap-3 rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#FFCA00]">
                        <!-- Gunungan Balatkop Icon -->
                        <div class="flex h-11 w-11 sm:h-12 sm:w-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-[#FFCA00] shadow-[2px_2px_0px_0px_#0f172a] group-hover:scale-105 transition-transform shrink-0">
                            <svg class="h-8 w-8 drop-shadow-xs" viewBox="0 0 64 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M32 3L43 22L60 12L54 46H10L4 12L21 22L32 3Z" fill="#FFCA00" stroke="#0f172a" stroke-width="2.5" stroke-linejoin="round"/>
                                <path d="M32 9L40 24L54 16L50 43H14L10 16L24 24L32 9Z" fill="#D97706" fill-opacity="0.35"/>
                                <path d="M32 16L37 19V22L32 19L27 22V19L32 16Z" fill="#0A2E9E"/>
                                <path d="M21 24L25 22V35L32 39L39 35V22L43 24V37L32 43L21 37V24Z" fill="#0A2E9E"/>
                                <circle cx="32" cy="30" r="4" fill="#0A2E9E"/>
                                <circle cx="32" cy="30" r="2.5" fill="#FFCA00"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-black text-sm tracking-tight text-white">Akademi Balatkop</span>
                            <span class="block font-bold text-xs text-[#FFCA00]">UKMK Jawa Tengah</span>
                        </div>
                    </a>

                    <!-- Tombol Kembali ke Beranda -->
                    <a href="{{ route('home') }}" class="min-h-[44px] rounded-full border border-white/70 bg-white/10 hover:bg-white/20 text-white px-4 py-2 text-xs font-bold transition-all shadow-sm inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Beranda</span>
                    </a>
                </div>

                <!-- Showcase Centerpiece -->
                <div class="relative z-10 my-auto py-8">
                    <!-- Pill Tagline with Caveat Accent -->
                    <div class="flex items-center gap-3 flex-wrap mb-4">
                        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-[#FFCA00] px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            <span class="h-2 w-2 rounded-full bg-slate-950 animate-pulse motion-reduce:animate-none"></span>
                            <span>Platform Pembelajaran Daring</span>
                        </div>
                        <span class="font-hand text-lg text-amber-200 hidden xl:inline-block">#MajuBarengUKM</span>
                    </div>

                    <!-- Headline using landing page Anton uppercase typography + Golden Curve -->
                    <h1 class="font-heading uppercase text-3xl sm:text-4xl xl:text-[42px] leading-[1.08] tracking-wider text-white">
                        Tingkatkan Kapasitas<br>
                        <span class="highlight-marker font-black text-2xl sm:text-3xl xl:text-[36px] my-1 inline-block">Koperasi &amp; UKM</span><br>
                        <span class="text-[#FFCA00] relative inline-block mt-1">
                            Jawa Tengah
                            <svg class="w-40 sm:w-48 h-3 mt-1 text-[#FFCA00]" viewBox="0 0 220 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M4 12C55 3 135 2.5 216 9.5" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>
                    <p class="mt-4 text-sm xl:text-base text-blue-100/90 leading-relaxed max-w-lg font-medium">
                        Akses modul terstandarisasi, bimbingan mentor berpengalaman, dan sertifikasi resmi dari Balatkop UKMK Provinsi Jawa Tengah.
                    </p>

                    <!-- Mascot Showcase Card (Neo-Brutalist / Claymorphic Fusion) -->
                    <div class="mt-6 rounded-3xl border-2 border-slate-900 bg-white/10 backdrop-blur-md p-6 shadow-[5px_5px_0px_0px_rgba(15,23,42,0.4)]">
                        <div class="flex items-center gap-5">
                            <div class="h-24 w-24 shrink-0 flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-amber-300 shadow-[3px_3px_0px_0px_#0f172a] overflow-hidden p-1.5">
                                <img src="{{ asset('asset/aball.png') }}" alt="Maskot Aball Edukasi Balatkop" width="96" height="96" class="h-full w-full object-contain drop-shadow-sm">
                            </div>
                            <div class="space-y-1.5">
                                <span class="inline-block rounded-lg border border-slate-900/40 bg-sky-300 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">
                                    Terbuka Untuk Pelaku Usaha
                                </span>
                                <p class="text-sm font-bold text-white leading-snug">
                                    Presensi kelas, tugas terpadu, quiz interaktif, dan sertifikat kelulusan dalam satu portal.
                                </p>
                            </div>
                        </div>

                        <!-- 3 Mini Highlights (Mirrors Landing Page & Dashboard Pillars) -->
                        <div class="mt-5 grid grid-cols-3 gap-2.5 pt-4 border-t border-white/20">
                            <div class="text-center rounded-2xl border border-slate-900/30 bg-white/10 p-2.5 shadow-[1.5px_1.5px_0px_0px_rgba(15,23,42,0.3)]">
                                <p class="text-[10px] font-bold text-blue-200 uppercase tracking-wider">Kurikulum</p>
                                <p class="text-xs font-black text-white mt-0.5">Praktis</p>
                            </div>
                            <div class="text-center rounded-2xl border border-slate-900/30 bg-white/10 p-2.5 shadow-[1.5px_1.5px_0px_0px_rgba(15,23,42,0.3)]">
                                <p class="text-[10px] font-bold text-blue-200 uppercase tracking-wider">Bimbingan</p>
                                <p class="text-xs font-black text-white mt-0.5">Mentor Ahli</p>
                            </div>
                            <div class="text-center rounded-2xl border border-slate-900/30 bg-white/10 p-2.5 shadow-[1.5px_1.5px_0px_0px_rgba(15,23,42,0.3)]">
                                <p class="text-[10px] font-bold text-blue-200 uppercase tracking-wider">Kelulusan</p>
                                <p class="text-xs font-black text-[#FFCA00] mt-0.5">Sertifikat Resmi</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Trust Logos & Official Attribution -->
                <div class="relative z-10 pt-4 border-t border-white/15">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-200/90 mb-3">
                        Pemerintah Provinsi Jawa Tengah &bull; Dinas Koperasi dan UKM
                    </p>
                    <div class="inline-flex items-center gap-3.5 px-4 py-2 rounded-2xl border-2 border-slate-900 bg-white/90 backdrop-blur-sm shadow-[3px_3px_0px_0px_rgba(15,23,42,0.4)] flex-wrap">
                        <img src="{{ asset('asset/pemprov.png') }}" alt="Logo Pemerintah Provinsi Jawa Tengah" width="40" height="40" class="h-7 w-auto object-contain hover:scale-105 transition-transform">
                        <span class="h-5 w-px bg-slate-300" aria-hidden="true"></span>
                        <img src="{{ asset('asset/diskopjtg.png') }}" alt="Logo Dinas Koperasi dan UKM Jawa Tengah" width="80" height="40" class="h-7 w-auto object-contain hover:scale-105 transition-transform">
                        <span class="h-5 w-px bg-slate-300" aria-hidden="true"></span>
                        <img src="{{ asset('asset/bltkp.png') }}" alt="Logo Balatkop UKMK Jawa Tengah" width="80" height="40" class="h-7 w-auto object-contain hover:scale-105 transition-transform">
                        <span class="h-5 w-px bg-slate-300" aria-hidden="true"></span>
                        <img src="{{ asset('asset/ngopeni-nglakoni.png') }}" alt="Logo Ngopeni Nglakoni Jawa Tengah" width="80" height="40" class="h-7 w-auto object-contain hover:scale-105 transition-transform">
                        <span class="h-5 w-px bg-slate-300" aria-hidden="true"></span>
                        <img src="{{ asset('asset/zilenial.png') }}" alt="Logo Zilenial Jawa Tengah" width="80" height="40" class="h-7 w-auto object-contain hover:scale-105 transition-transform">
                    </div>
                </div>
            </aside>

            <!-- RIGHT MAIN: Dashboard Canvas holding Auth Slot & Mobile Responsive Structure -->
            <main class="flex min-h-screen flex-col justify-between bg-[#F0F5FF] px-4 py-6 sm:px-6 sm:py-8 lg:col-span-7 xl:col-span-6 lg:px-10 xl:px-14">
                
                <!-- MOBILE HEADER (< lg) -->
                <header class="lg:hidden w-full max-w-lg mx-auto mb-4 flex items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6]">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-slate-900 bg-[#FFCA00] shadow-[2px_2px_0px_0px_#0f172a] shrink-0">
                            <svg class="h-6 w-6" viewBox="0 0 64 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M32 3L43 22L60 12L54 46H10L4 12L21 22L32 3Z" fill="#FFCA00" stroke="#0f172a" stroke-width="2.5" stroke-linejoin="round"/>
                                <path d="M32 9L40 24L54 16L50 43H14L10 16L24 24L32 9Z" fill="#D97706" fill-opacity="0.35"/>
                                <circle cx="32" cy="30" r="4" fill="#0A2E9E"/>
                                <circle cx="32" cy="30" r="2.5" fill="#FFCA00"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-black text-sm tracking-tight text-slate-900">Akademi Balatkop</span>
                            <span class="block font-bold text-[11px] text-[#0A34C6]">UKMK Jawa Tengah</span>
                        </div>
                    </a>

                    <a href="{{ route('home') }}" class="min-h-[44px] rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-50 text-slate-900 px-3.5 py-2 text-xs font-bold shadow-[2px_2px_0px_0px_#0f172a] inline-flex items-center gap-1.5 transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Beranda</span>
                    </a>
                </header>

                <!-- MOBILE BRAND STRIP (< lg) Compact & Non-redundant -->
                <div class="lg:hidden w-full max-w-lg mx-auto mb-4">
                    <div class="relative overflow-hidden rounded-2xl border-2 border-slate-900 bg-gradient-to-r from-[#0A34C6] via-[#0E2285] to-[#144CE8] p-3.5 sm:p-4 text-white shadow-[3px_3px_0px_0px_#0f172a]">
                        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-60" aria-hidden="true"></div>
                        <div class="relative z-10 flex items-center justify-between gap-3">
                            <div>
                                <span class="inline-block rounded-full border border-white/40 bg-white/15 px-2.5 py-0.5 text-[10px] font-black uppercase text-amber-300">
                                    Portal Pelatihan Resmi
                                </span>
                                <h2 class="mt-1 text-sm sm:text-base font-black text-white tracking-tight">Akademi Balatkop UKMK</h2>
                                <p class="text-[11px] sm:text-xs text-blue-100 font-medium">Tingkatkan kompetensi bisnis &amp; daya saing.</p>
                            </div>
                            <div class="h-13 w-13 sm:h-14 sm:w-14 shrink-0 rounded-xl border-2 border-slate-900 bg-amber-300 shadow-[2px_2px_0px_0px_#0f172a] p-1 flex items-center justify-center">
                                <img src="{{ asset('asset/aball.png') }}" alt="Maskot Aball" width="52" height="52" class="h-full w-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card Slot Center Container -->
                <div class="mx-auto w-full max-w-lg my-auto py-1 sm:py-2">
                    {{ $slot }}
                </div>

                <!-- BOTTOM FOOTER -->
                <footer class="w-full max-w-lg mx-auto pt-4 sm:pt-6 text-center text-xs text-slate-500 font-medium">
                    <div class="flex items-center justify-center gap-2 mb-1.5 flex-wrap text-slate-600 font-semibold text-[11px] sm:text-xs">
                        <span>Balatkop UKMK</span>
                        <span>&bull;</span>
                        <span>Dinas Koperasi &amp; UKM Jateng</span>
                        <span>&bull;</span>
                        <span>Jawa Tengah</span>
                    </div>
                    <p>&copy; {{ date('Y') }} Edu-BALATKOPUKM. Hak cipta dilindungi.</p>
                </footer>
            </main>
        </div>
        @fluxScripts
    </body>
</html>
