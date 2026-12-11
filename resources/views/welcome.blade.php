<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akademi Balatkop UKM - Platform Pelatihan Digital Jawa Tengah</title>
    <!-- Fonts: Anton for Condensed Bold Headers, Plus Jakarta Sans for Body, Caveat for annotations -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['"Anton"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        hand: ['"Caveat"', 'cursive'],
                    },
                    colors: {
                        ency: {
                            blue: '#1940E6',
                            darkblue: '#0E2285',
                            navy: '#0B1754',
                            yellow: '#FFCA00',
                            gold: '#F4BA00',
                            cream: '#FEF8EA',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        a[href], button, summary, select, label[for], [role="button"], [role="tab"], [role="switch"] {
            cursor: pointer;
        }
        :disabled, [disabled], [aria-disabled="true"] {
            cursor: not-allowed;
        }
        .font-heading {
            font-family: 'Anton', -apple-system, sans-serif;
            letter-spacing: 0.025em;
            text-transform: uppercase;
        }
        .font-hand {
            font-family: 'Caveat', cursive;
        }
        /* Custom highlight marker ala Design by Ency */
        .highlight-marker {
            background-color: #FFCA00;
            color: #0E2285;
            padding: 0.1em 0.35em;
            border-radius: 0.25rem;
            display: inline-block;
            transform: rotate(-1.5deg);
        }
        /* Continuous Logo Marquee */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 24s linear infinite;
        }
        .animate-marquee:hover,
        .animate-marquee:focus-within,
        .animate-marquee.is-paused {
            animation-play-state: paused;
        }
        @media (prefers-reduced-motion: reduce) {
            .animate-marquee {
                animation: none !important;
                transform: none !important;
            }
        }
        /* Subtle fine grid background on blue hero */
        .bg-grid-pattern {
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.075) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.075) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .marquee-fade-mask {
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
        }
    
        /* Scroll Progress Bar */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(to right, #FFCA00, #F4BA00, #FFD000);
            z-index: 9999;
            transform-origin: left;
            transform: scaleX(0);
            transition: transform 0.08s ease-out;
            pointer-events: none;
        }

        /* Scroll Reveal & Motion Animations */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .scroll-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .scroll-reveal-left {
            opacity: 0;
            transform: translateX(-32px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .scroll-reveal-left.is-visible {
            opacity: 1;
            transform: translateX(0);
        }
        .scroll-reveal-right {
            opacity: 0;
            transform: translateX(32px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .scroll-reveal-right.is-visible {
            opacity: 1;
            transform: translateX(0);
        }
        .delay-1 { transition-delay: 0.1s; }
        .delay-2 { transition-delay: 0.2s; }
        .delay-3 { transition-delay: 0.3s; }
        .delay-4 { transition-delay: 0.4s; }

        /* ========================================================
           ANIMASI ENTRANCE SAAT MEMBUKA WEB (PAGE LOAD)
           Teks E-Learning, Akademi Balatkop, UKMK Jateng Muncul Satu per Satu dari KIRI
           dan Icon Hero Lainnya Muncul Berurutan Halus
           ======================================================== */
        @keyframes heroTextRevealFromLeft {
            0% {
                opacity: 0;
                transform: translateX(-44px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes heroFadeScale {
            0% {
                opacity: 0;
                transform: scale(0.92) translateY(14px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes heroFadeUp {
            0% {
                opacity: 0;
                transform: translateY(22px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroPopIcon {
            0% {
                opacity: 0;
                transform: scale(0.4);
            }
            75% {
                transform: scale(1.15);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes heroDrawUnderline {
            0% {
                opacity: 0;
                transform: scaleX(0);
            }
            100% {
                opacity: 1;
                transform: scaleX(1);
            }
        }

        /* Hero Entrance Elements (Teks Muncul Satu per Satu dari Kiri) */
        .hero-badge-in {
            opacity: 0;
            animation: heroFadeScale 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.08s forwards;
            will-change: opacity, transform;
        }
        .hero-line-1 {
            display: inline-block;
            opacity: 0;
            animation: heroTextRevealFromLeft 0.72s cubic-bezier(0.16, 1, 0.3, 1) 0.18s forwards;
            will-change: opacity, transform;
        }
        .hero-line-2 {
            display: inline-block;
            opacity: 0;
            animation: heroTextRevealFromLeft 0.72s cubic-bezier(0.16, 1, 0.3, 1) 0.42s forwards;
            will-change: opacity, transform;
        }
        .hero-line-3 {
            display: inline-block;
            opacity: 0;
            animation: heroTextRevealFromLeft 0.72s cubic-bezier(0.16, 1, 0.3, 1) 0.68s forwards;
            will-change: opacity, transform;
        }
        .hero-underline-svg {
            transform-origin: left center;
            opacity: 0;
            animation: heroDrawUnderline 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.90s forwards;
            will-change: opacity, transform;
        }
        .hero-desc-in {
            opacity: 0;
            animation: heroFadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.82s forwards;
            will-change: opacity, transform;
        }
        .hero-cta-in {
            opacity: 0;
            animation: heroFadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.98s forwards;
            will-change: opacity, transform;
        }
        .hero-mascot-in {
            opacity: 0;
            animation: heroFadeScale 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.35s forwards;
            will-change: opacity, transform;
        }
        .hero-spark-in {
            opacity: 0;
            animation: heroPopIcon 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) 0.85s forwards;
            will-change: opacity, transform;
        }
        .hero-feat-1 {
            opacity: 0;
            animation: heroFadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 1.10s forwards;
            will-change: opacity, transform;
        }
        .hero-feat-2 {
            opacity: 0;
            animation: heroFadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 1.25s forwards;
            will-change: opacity, transform;
        }
        .hero-feat-3 {
            opacity: 0;
            animation: heroFadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 1.40s forwards;
            will-change: opacity, transform;
        }

        /* ========================================================
           ANIMASI SCROLL: TEKS SATU-SATU & ICON POP & HALUS
           ======================================================== */
        .scroll-word-reveal {
            display: inline-block;
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1), transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--delay, 0ms);
            will-change: opacity, transform;
        }
        .is-visible .scroll-word-reveal,
        .scroll-word-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-icon-pop {
            opacity: 0;
            transform: scale(0.55);
            transition: opacity 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            transition-delay: var(--delay, 0ms);
            will-change: opacity, transform;
        }
        .is-visible .scroll-icon-pop,
        .scroll-icon-pop.is-visible {
            opacity: 1;
            transform: scale(1);
        }

        .scroll-card-smooth {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--delay, 0ms);
            will-change: opacity, transform;
        }
        .is-visible .scroll-card-smooth,
        .scroll-card-smooth.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .scroll-reveal,
            .scroll-reveal-left,
            .scroll-reveal-right,
            .hero-badge-in,
            .hero-line-1,
            .hero-line-2,
            .hero-line-3,
            .hero-underline-svg,
            .hero-desc-in,
            .hero-cta-in,
            .hero-mascot-in,
            .hero-spark-in,
            .hero-feat-1,
            .hero-feat-2,
            .hero-feat-3,
            .scroll-word-reveal,
            .scroll-icon-pop,
            .scroll-card-smooth {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                animation: none !important;
            }
            #scroll-progress {
                display: none !important;
            }
            #desktop-capsule-nav {
                transition: none !important;
                transform: none !important;
            }
        }

        /* Transisi Halus Kapsul Navigasi Menghilang ke Kiri Saat Scroll */
        #desktop-capsule-nav {
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.38s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            will-change: transform, opacity;
        }
        #desktop-capsule-nav.nav-hidden-left {
            transform: translateX(-160px);
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans antialiased overflow-x-hidden selection:bg-[#FFCA00] selection:text-[#0E2285]">
    <div id="scroll-progress" aria-hidden="true"></div>

    <!-- ==========================================
         KAPSUL NAVIGASI MELAYANG (FLOATING STICKY CAPSULE)
         Cuma elemen kapsul navigasi ini yang melayang dan mengikuti layar
         Kotak semi transparan sesuai contoh pada gambar (badge daring)
         ========================================== -->
    <div id="floating-capsule-wrap" class="pointer-events-none fixed top-3 sm:top-3.5 inset-x-0 z-50 hidden lg:flex justify-center transition-all duration-300">
        <nav id="desktop-capsule-nav" class="pointer-events-auto flex items-center gap-1 rounded-full bg-white/15 border border-white/40 p-1.5 shadow-xl backdrop-blur-md" aria-label="Navigasi Utama">
            <a href="#beranda" class="nav-pill min-h-[38px] inline-flex items-center rounded-full bg-[#FFCA00] text-slate-900 px-5 sm:px-6 py-2 text-xs sm:text-sm font-bold transition-all duration-200 shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="beranda">
                Beranda
            </a>
            <a href="#tentang" class="nav-pill min-h-[38px] inline-flex items-center rounded-full text-white hover:bg-[#FFCA00] hover:text-slate-900 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="tentang">
                Tentang Kami
            </a>
            <a href="#program" class="nav-pill min-h-[38px] inline-flex items-center rounded-full text-white hover:bg-[#FFCA00] hover:text-slate-900 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="program">
                Program
            </a>
            <a href="#solusi" class="nav-pill min-h-[38px] inline-flex items-center rounded-full text-white hover:bg-[#FFCA00] hover:text-slate-900 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="solusi">
                Kelas
            </a>
            <a href="#testimoni" class="nav-pill min-h-[38px] inline-flex items-center rounded-full text-white hover:bg-[#FFCA00] hover:text-slate-900 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="testimoni">
                Testimoni
            </a>
            <a href="#kontak" class="nav-pill min-h-[38px] inline-flex items-center rounded-full text-white hover:bg-[#FFCA00] hover:text-slate-900 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]" data-target="kontak">
                Kontak
            </a>
        </nav>
    </div>

    <!-- ==========================================
         HERO SECTION (SESUAI DESAIN GAMBAR KEDUA)
         Grid 2 Kolom, 3 Fitur Utama, &
         Banner Kuning Melengkung Logo Pemerintah Bergerak
         ========================================== -->
    <section class="bg-[#0A34C6] bg-gradient-to-b from-[#0A34C6] via-[#0E40D8] to-[#144CE8] text-white relative pt-3 sm:pt-4 pb-0 overflow-hidden">
        
        <!-- Layer Grid Halus Terpisah agar Tidak Bentrok dengan Gradient Tailwind -->
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern" aria-hidden="true"></div>

        <!-- Header Hero Statis (Logo & Tombol Aksi tergulung secara wajar saat scroll) -->
        <header class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-30 mb-8 sm:mb-10">
            <div class="flex items-center justify-between gap-3 py-2">
                
                <!-- Logo Kiri + Pembatas Vertikal -->
                <div class="flex items-center gap-5 shrink-0">
                    <a href="/" class="flex items-center gap-3 text-white group focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#FFCA00] rounded-xl">
                        <!-- Icon Gunungan Emas Balatkop -->
                        <div class="w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center shrink-0">
                            <svg class="w-full h-full drop-shadow-md group-hover:scale-105 transition-transform" viewBox="0 0 64 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <!-- Gunungan Wing Kiri & Kanan + Puncak Tengah -->
                                <path d="M32 3L43 22L60 12L54 46H10L4 12L21 22L32 3Z" fill="#FFCA00" stroke="#B45309" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M32 9L40 24L54 16L50 43H14L10 16L24 24L32 9Z" fill="#D97706" fill-opacity="0.35"/>
                                <!-- Emblem Hexagonal Balatkop di Tengah -->
                                <path d="M32 16L37 19V22L32 19L27 22V19L32 16Z" fill="#0A2E9E"/>
                                <path d="M21 24L25 22V35L32 39L39 35V22L43 24V37L32 43L21 37V24Z" fill="#0A2E9E"/>
                                <circle cx="32" cy="30" r="4.5" fill="#0A2E9E"/>
                                <circle cx="32" cy="30" r="3" fill="#FFCA00"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-extrabold text-sm sm:text-base tracking-tight text-white">Akademi</span>
                            <span class="block font-extrabold text-sm sm:text-base tracking-tight text-white">Balatkop UKMK</span>
                            <span class="block font-bold text-[11px] sm:text-xs text-[#FFCA00]">Jawa Tengah</span>
                        </div>
                    </a>
                    <span class="hidden lg:block h-8 w-px bg-white/25" aria-hidden="true"></span>
                </div>

                <!-- Spacer di Desktop untuk Menjaga Keseimbangan Layout Ruang Kapsul Navigasi -->
                <div class="hidden lg:block w-[530px] h-[46px] pointer-events-none" aria-hidden="true"></div>

                <!-- Tombol Aksi Kanan (Masuk & Daftar + Toggle Menu Mobile) -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="min-h-[44px] rounded-full bg-[#FFCA00] hover:bg-[#F4BA00] text-slate-900 px-4 sm:px-6 py-2 text-xs sm:text-sm font-extrabold transition shadow-md inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <span>Dashboard</span>
                            <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                            @csrf
                            <button type="submit" class="min-h-[44px] rounded-full border border-white/60 bg-white/10 hover:bg-white/20 text-white px-4 py-2 text-xs sm:text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="min-h-[44px] rounded-full border border-white/70 bg-white/10 hover:bg-white/20 text-white px-4 sm:px-5 py-2 text-xs sm:text-sm font-bold transition inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                            <i class="fas fa-user text-xs" aria-hidden="true"></i>
                            <span>Masuk</span>
                        </a>
                        <a href="https://sipentol.dinkop-umkm.jatengprov.go.id/pendaftaran-publik" target="_blank" rel="noopener noreferrer" class="min-h-[44px] rounded-full bg-[#FFCA00] hover:bg-[#F4BA00] text-slate-900 px-4 sm:px-6 py-2 text-xs sm:text-sm font-extrabold transition shadow-md inline-flex items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <span>Daftar</span>
                            <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                    @endauth

                    <!-- Tombol Hamburger Navigasi Mobile (< lg) -->
                    <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-hero-nav" aria-label="Buka menu navigasi" class="lg:hidden min-h-[44px] min-w-[44px] rounded-full border border-white/50 bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                        <i class="fas fa-bars text-sm" id="mobile-nav-icon" aria-hidden="true"></i>
                    </button>
                </div>

            </div>

            <!-- Menu Navigasi Mobile (< lg) Semi Transparan -->
            <nav id="mobile-hero-nav" aria-label="Navigasi Mobile" class="hidden lg:hidden mt-3 rounded-2xl bg-[#0B1754]/95 border border-white/25 p-3 shadow-xl backdrop-blur-md">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs sm:text-sm font-semibold">
                    <a href="#beranda" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl bg-[#FFCA00] text-slate-900 font-extrabold px-3 py-2 transition hover:bg-[#FFCA00] hover:text-slate-900" data-target="beranda">Beranda</a>
                    <a href="#tentang" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl hover:bg-[#FFCA00] hover:text-slate-900 text-white px-3 py-2 transition" data-target="tentang">Tentang Kami</a>
                    <a href="#program" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl hover:bg-[#FFCA00] hover:text-slate-900 text-white px-3 py-2 transition" data-target="program">Program</a>
                    <a href="#solusi" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl hover:bg-[#FFCA00] hover:text-slate-900 text-white px-3 py-2 transition" data-target="solusi">Kelas</a>
                    <a href="#testimoni" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl hover:bg-[#FFCA00] hover:text-slate-900 text-white px-3 py-2 transition" data-target="testimoni">Testimoni</a>
                    <a href="#kontak" class="mobile-nav-pill min-h-[44px] flex items-center justify-center rounded-xl hover:bg-[#FFCA00] hover:text-slate-900 text-white px-3 py-2 transition" data-target="kontak">Kontak</a>
                </div>
            </nav>
        </header>

        <!-- ==========================================
             HERO CONTENT: 2-COLUMN LAYOUT
             Kiri: Badge, Judul, Deskripsi & Tombol
             Kanan: Maskot Balatkop UKMK Jateng
             ========================================== -->
        <div id="beranda" class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
                
                <!-- KOLOM KIRI -->
                <div class="lg:col-span-6 text-center lg:text-left space-y-5 sm:space-y-6">
                    
                    <!-- Badge Kapsul Atas -->
                    <div class="hero-badge-in inline-flex items-center gap-2.5 rounded-full border border-white/45 bg-white/10 backdrop-blur-sm px-4 py-1.5 text-xs sm:text-sm font-semibold text-white shadow-sm">
                        <img src="{{ asset('asset/bl.png') }}" alt="Logo Balatkop" class="h-4 sm:h-5 w-auto object-contain shrink-0">
                        <span>Platform Pembelajaran Daring</span>
                    </div>

                    <!-- Headline Utama Sesuai Gambar Kedua (Animasi Teks Muncul Satu per Satu) -->
                    <h1 class="font-sans font-extrabold text-4xl sm:text-5xl md:text-6xl xl:text-[62px] tracking-tight leading-[1.08] text-white">
                        <span class="hero-line-1">E-Learning</span><br>
                        <span class="hero-line-2">Akademi Balatkop</span><br>
                        <span class="hero-line-3 text-[#FFCA00] relative inline-block mt-0.5">
                            UKMK Jateng
                            <svg class="hero-underline-svg w-40 sm:w-52 h-3.5 mt-1 text-[#FFCA00] mx-auto lg:mx-0" viewBox="0 0 220 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M4 12C55 3 135 2.5 216 9.5" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>

                    <!-- Deskripsi Paragraf -->
                    <p class="hero-desc-in text-sm sm:text-base md:text-[17px] text-blue-100/95 font-normal leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Platform pembelajaran digital untuk meningkatkan kompetensi, pengetahuan, dan kapasitas pelaku koperasi dan UMKM di Jawa Tengah.
                    </p>

                    <!-- Tombol CTA -->
                    <div class="hero-cta-in flex flex-wrap items-center justify-center lg:justify-start gap-3.5 sm:gap-4 pt-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="min-h-[48px] rounded-full bg-[#FFCA00] hover:bg-[#F4BA00] text-slate-900 px-6 sm:px-7 py-3 text-sm sm:text-base font-extrabold shadow-lg hover:scale-105 transition-all inline-flex items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-900 text-[#FFCA00] text-[10px]">
                                    <i class="fas fa-play ml-0.5" aria-hidden="true"></i>
                                </span>
                                <span>Buka Dashboard</span>
                                <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </a>
                            <a href="#program" class="min-h-[48px] rounded-full border border-white/65 hover:border-white bg-white/5 hover:bg-white/15 text-white px-6 sm:px-7 py-3 text-sm sm:text-base font-bold transition inline-flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                                <i class="fas fa-book-open text-sm" aria-hidden="true"></i>
                                <span>Lihat Program</span>
                            </a>
                        @else
                            <a href="https://sipentol.dinkop-umkm.jatengprov.go.id/pendaftaran-publik" target="_blank" rel="noopener noreferrer" class="min-h-[48px] rounded-full bg-[#FFCA00] hover:bg-[#F4BA00] text-slate-900 px-6 sm:px-7 py-3 text-sm sm:text-base font-extrabold shadow-lg hover:scale-105 transition-all inline-flex items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-900 text-[#FFCA00] text-[10px]">
                                    <i class="fas fa-play ml-0.5" aria-hidden="true"></i>
                                </span>
                                <span>Mulai Belajar</span>
                                <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </a>
                            <a href="#program" class="min-h-[48px] rounded-full border border-white/65 hover:border-white bg-white/5 hover:bg-white/15 text-white px-6 sm:px-7 py-3 text-sm sm:text-base font-bold transition inline-flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFCA00]">
                                <i class="fas fa-book-open text-sm" aria-hidden="true"></i>
                                <span>Lihat Program</span>
                            </a>
                        @endauth
                    </div>

                </div>

                <!-- KOLOM KANAN: Ilustrasi Maskot Balatkop UKMK Jateng -->
                <div class="lg:col-span-6 relative flex items-center justify-center pt-4 lg:pt-0">
                    <div class="relative w-full max-w-lg lg:max-w-xl flex items-center justify-center">
                        
                        <!-- Aksen Busur Biru di Belakang Maskot -->
                        <svg class="hero-mascot-in pointer-events-none absolute -left-6 sm:-left-10 top-6 w-48 sm:w-64 h-48 sm:h-64 text-[#3B82F6]/35" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M35 165C15 110 45 45 115 25" stroke="currentColor" stroke-width="22" stroke-linecap="round"/>
                        </svg>

                        <!-- Aksen Garis Percikan Kuning Kiri Bawah -->
                        <svg class="hero-spark-in pointer-events-none absolute left-2 sm:left-6 bottom-10 w-10 h-10 text-[#FFCA00]" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M26 10L6 20" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            <path d="M32 22L16 38" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                        </svg>

                        <!-- Aksen 3 Garis Percikan Kuning Kanan Tengah (Sesuai Gambar Kedua) -->
                        <svg class="hero-spark-in pointer-events-none absolute -right-1 sm:right-1 top-1/2 -translate-y-4 w-11 h-12 text-[#FFCA00]" viewBox="0 0 52 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M10 18L32 6" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            <path d="M12 29L38 22" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            <path d="M12 40L36 40" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                        </svg>

                        <!-- Gambar Maskot Utama -->
                        <div class="hero-mascot-in relative z-10 flex items-center justify-center">
                            <img src="{{ asset('asset/aball.png') }}" alt="Ilustrasi E-Learning Akademi Balatkop UKMK Jateng" width="600" height="480" fetchpriority="high" class="w-full max-w-[440px] sm:max-w-[520px] lg:max-w-[560px] h-auto object-contain drop-shadow-[0_20px_35px_rgba(0,0,0,0.45)]">
                        </div>

                    </div>
                </div>

            </div>

            <!-- ==========================================
                 3 FITUR UTAMA DI BAWAH HERO
                 (Akses Fleksibel, Materi Terstruktur, Pantau Progres)
                 ========================================== -->
            <div class="mt-6 sm:mt-8 pt-2 pb-6 relative z-20">
                <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-0 items-center">
                    
                    <!-- Fitur 1: Akses Fleksibel -->
                    <div class="hero-feat-1 flex items-center justify-center gap-3.5 px-4 md:border-r md:border-white/25">
                        <div class="shrink-0 text-blue-100">
                            <svg class="w-9 h-9" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="6" y="8" width="24" height="16" rx="2.5" stroke="currentColor" stroke-width="2.2"/>
                                <path d="M3 27H33" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="font-bold text-white text-sm sm:text-base leading-snug">Akses Fleksibel</h2>
                            <p class="text-xs text-blue-100/85 font-medium">Belajar kapan saja, di mana saja</p>
                        </div>
                    </div>

                    <!-- Fitur 2: Materi Terstruktur -->
                    <div class="hero-feat-2 flex items-center justify-center gap-3.5 px-4 md:border-r md:border-white/25">
                        <div class="shrink-0 text-blue-100">
                            <svg class="w-9 h-9" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M18 7L30 13.5L18 20L6 13.5L18 7Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                                <path d="M6 19.5L18 26L30 19.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6 25L18 31.5L30 25" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="font-bold text-white text-sm sm:text-base leading-snug">Materi Terstruktur</h2>
                            <p class="text-xs text-blue-100/85 font-medium">Alur pembelajaran berurutan</p>
                        </div>
                    </div>

                    <!-- Fitur 3: Pantau Progres -->
                    <div class="hero-feat-3 flex items-center justify-center gap-3.5 px-4">
                        <div class="shrink-0 text-blue-100">
                            <svg class="w-9 h-9" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="7" y="19" width="5" height="10" rx="1" stroke="currentColor" stroke-width="2.2"/>
                                <rect x="15.5" y="14" width="5" height="15" rx="1" stroke="currentColor" stroke-width="2.2"/>
                                <rect x="24" y="8" width="5" height="21" rx="1" stroke="currentColor" stroke-width="2.2"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="font-bold text-white text-sm sm:text-base leading-snug">Pantau Progres</h2>
                            <p class="text-xs text-blue-100/85 font-medium">Lihat perkembangan belajar Anda</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ==========================================
             BANNER KUNING MELENGKUNG PENUH (SESUAI GAMBAR KEDUA)
             DENGAN LOGO PEMERINTAH BERGERAK (MARQUEE)
             ========================================== -->
        <div class="relative z-20 mt-4 px-1.5 sm:px-3">
            <div class="w-full rounded-t-[34px] sm:rounded-t-[44px] bg-white pt-2.5 sm:pt-3.5 px-2.5 sm:px-3.5 pb-6 sm:pb-8 shadow-[0_-10px_35px_rgba(10,46,158,0.18)]">
                <div class="w-full rounded-[26px] sm:rounded-[32px] bg-[#FFD000] py-6 sm:py-8 overflow-hidden relative">
                    <div class="marquee-fade-mask overflow-hidden">
                        <div id="gov-logo-marquee" class="animate-marquee items-center">
                            
                            <!-- Set 1 Logo Pemerintah (Langsung di Atas Latar Kuning Sesuai Gambar Kedua) -->
                            <div class="flex items-center gap-14 sm:gap-20 pr-14 sm:pr-20 shrink-0">
                                <!-- 1. Balatkop UKM Jawa Tengah -->
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/bltkp.png') }}" alt="Logo Balatkop UKM Provinsi Jawa Tengah" width="120" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.28)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">BALATKOP</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90 uppercase">UKMK JATENG</span>
                                    </div>
                                </div>

                                <!-- 2. Pemerintah Provinsi Jawa Tengah -->
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/pemprov.png') }}" alt="Logo Pemerintah Provinsi Jawa Tengah" width="48" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.2)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">PEMPROV JATENG</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Provinsi Jawa Tengah</span>
                                    </div>
                                </div>

                                <!-- 3. Dinas Koperasi dan UKM Jawa Tengah -->
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/diskopjtg.png') }}" alt="Logo Dinas Koperasi dan UKM Jawa Tengah" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">DISKOP UKM</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Jawa Tengah</span>
                                    </div>
                                </div>

                                <!-- 4. Ngopeni Nglakoni Jawa Tengah -->
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/ngopeni-nglakoni.png') }}" alt="Logo Ngopeni Nglakoni Jawa Tengah" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">NGOPENI NGLAKONI</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Jawa Tengah</span>
                                    </div>
                                </div>

                                <!-- 5. Zilenial Jawa Tengah -->
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/zilenial.png') }}" alt="Logo Zilenial Jawa Tengah" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.25)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">ZILENIAL JATENG</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Pemberdayaan Ekonomi</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Set 2 Logo Pemerintah (Duplikat Identik untuk Animasi Infinite Loop Halus) -->
                            <div class="flex items-center gap-14 sm:gap-20 pr-14 sm:pr-20 shrink-0" aria-hidden="true">
                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/bltkp.png') }}" alt="" width="120" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.28)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">BALATKOP</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90 uppercase">UKMK JATENG</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/pemprov.png') }}" alt="" width="48" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.2)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">PEMPROV JATENG</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Provinsi Jawa Tengah</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/diskopjtg.png') }}" alt="" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">DISKOP UKM</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Jawa Tengah</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/ngopeni-nglakoni.png') }}" alt="" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">NGOPENI NGLAKONI</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Jawa Tengah</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 shrink-0">
                                    <img src="{{ asset('asset/zilenial.png') }}" alt="" width="140" height="48" class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_1px_2px_rgba(11,23,84,0.25)]">
                                    <div class="text-left leading-tight">
                                        <span class="block font-black text-xs sm:text-sm text-[#0B1754] tracking-tight uppercase">ZILENIAL JATENG</span>
                                        <span class="block font-bold text-[11px] sm:text-xs text-[#0B1754]/90">Pemberdayaan Ekonomi</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- ==========================================
         "APAKAH INI ANDA?" (PAIN POINTS CHECKLIST)
         ========================================== -->
    <section id="tentang" class="scroll-reveal py-20 sm:py-28 bg-[#FEF8EA] border-b-2 border-slate-900/10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
            
            <div class="text-center mb-12">
                <div class="inline-block mb-3">
                    <span class="highlight-marker font-heading text-sm sm:text-base tracking-wider px-3 py-1">
                        KENDALA PELAKU USAHA
                    </span>
                </div>
                <h2 class="font-heading text-4xl sm:text-6xl text-[#0E2285] tracking-tight uppercase">
                    <span class="scroll-word-reveal" style="--delay: 50ms;">APAKAH</span>
                    <span class="scroll-word-reveal" style="--delay: 150ms;">ANDA</span>
                    <span class="scroll-word-reveal" style="--delay: 250ms;">MENGALAMI</span>
                    <span class="scroll-word-reveal" style="--delay: 350ms;">INI?</span>
                </h2>
                <p class="mt-4 text-slate-600 text-sm sm:text-base font-medium max-w-xl mx-auto">
                    Banyak pelaku usaha kecil menengah memiliki produk hebat, namun menghadapi tantangan dalam mengembangkan pasarnya:
                </p>
            </div>

            <!-- Card Checklist Ency Style -->
            <div class="scroll-card-smooth rounded-3xl border-4 border-slate-900 bg-white overflow-hidden shadow-[8px_8px_0px_0px_#FFCA00]" style="--delay: 120ms;">
                <div class="bg-[#FFCA00] border-b-4 border-slate-900 px-6 py-4 flex items-center justify-between">
                    <span class="font-heading text-lg text-slate-900 tracking-wider">TANTANGAN BISNIS UMKM</span>
                    <span class="text-xs font-bold text-slate-900 uppercase">IDENTIFIKASI MASALAH</span>
                </div>

                <div class="p-6 sm:p-10 divide-y-2 divide-slate-100 space-y-4">
                    
                    <div class="flex items-start gap-4 pt-4 first:pt-0">
                        <span class="scroll-icon-pop flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 font-black text-sm" style="--delay: 100ms;">✕</span>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Sulit Memasarkan Produk Secara Online</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Sudah buat akun toko online tapi sepi pesanan dan bingung strategi promosi yang efektif.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-4">
                        <span class="scroll-icon-pop flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 font-black text-sm" style="--delay: 200ms;">✕</span>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Pencatatan Keuangan Masih Manual</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Uang pribadi dan kas usaha masih tercampur tanpa pembukuan keuangan yang teratur.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-4">
                        <span class="scroll-icon-pop flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 font-black text-sm" style="--delay: 300ms;">✕</span>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Belum Memiliki Izin & Legalitas Usaha Lengkap</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Kerap terkendala syarat sertifikasi halal, NIB, PIRT, dan izin edar resmi dari pemerintah.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-4">
                        <span class="scroll-icon-pop flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 font-black text-sm" style="--delay: 400ms;">✕</span>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Tidak Ada Mentor Pendamping</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Bingung bertanya ketika bisnis menemui jalan buntu dan butuh arahan strategi dari praktisi ahli.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================
         DARK NAVY SECTION: "THAT'S THE BIT WE FIX"
         ========================================== -->
    <section id="solusi" class="scroll-reveal py-20 sm:py-28 bg-[#0B1754] text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl text-center">
            
            <div class="inline-block mb-3">
                <span class="highlight-marker font-heading text-sm sm:text-base tracking-wider px-3 py-1">
                    SOLUSI DARI KAMI
                </span>
            </div>

            <h2 class="font-heading text-4xl sm:text-6xl md:text-7xl text-white tracking-tight uppercase leading-tight">
                <span class="scroll-word-reveal" style="--delay: 50ms;">ITULAH</span>
                <span class="scroll-word-reveal" style="--delay: 130ms;">BAGIAN</span>
                <span class="scroll-word-reveal" style="--delay: 210ms;">YANG</span>
                <span class="scroll-word-reveal" style="--delay: 290ms;">KAMI</span>
                <span class="scroll-word-reveal text-[#FFCA00]" style="--delay: 370ms;">BENAHI</span>
            </h2>

            <p class="mt-6 max-w-2xl mx-auto text-sm sm:text-base text-blue-200 font-medium leading-relaxed">
                Di Akademi Balatkop UKM, kurikulum disusun praktis tanpa teori berbelit. Peserta langsung mempraktikkan langkah digitalisasi bisnis dengan pantauan mentor profesional.
            </p>

            <div class="scroll-card-smooth mt-12 sm:mt-16 rounded-3xl border-4 border-slate-900 bg-[#0E2285] p-4 sm:p-8 shadow-2xl relative" style="--delay: 100ms;">
                <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-6 text-xs text-blue-200">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                    </div>
                    <span class="font-mono text-xs">https://akademi.balatkopukm.id</span>
                    <div class="w-12"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left">
                    <div class="scroll-card-smooth rounded-2xl bg-white/5 border border-white/10 p-5 hover:bg-white/10 transition" style="--delay: 150ms;">
                        <div class="scroll-icon-pop h-10 w-10 rounded-xl bg-[#FFCA00] text-[#0E2285] flex items-center justify-center font-heading text-lg mb-3" style="--delay: 220ms;">
                            01
                        </div>
                        <h4 class="font-heading text-lg text-white">MODUL VIDEO HD</h4>
                        <p class="text-xs text-blue-200 mt-1">Akses materi praktis kapan saja dari HP atau laptop Anda secara mandiri.</p>
                    </div>

                    <div class="scroll-card-smooth rounded-2xl bg-white/5 border border-white/10 p-5 hover:bg-white/10 transition" style="--delay: 260ms;">
                        <div class="scroll-icon-pop h-10 w-10 rounded-xl bg-[#FFCA00] text-[#0E2285] flex items-center justify-center font-heading text-lg mb-3" style="--delay: 330ms;">
                            02
                        </div>
                        <h4 class="font-heading text-lg text-white">FORUM MENTOR</h4>
                        <p class="text-xs text-blue-200 mt-1">Ruang diskusi dua arah untuk konsultasi kendala bisnis riil Anda.</p>
                    </div>

                    <div class="scroll-card-smooth rounded-2xl bg-white/5 border border-white/10 p-5 hover:bg-white/10 transition" style="--delay: 370ms;">
                        <div class="scroll-icon-pop h-10 w-10 rounded-xl bg-[#FFCA00] text-[#0E2285] flex items-center justify-center font-heading text-lg mb-3" style="--delay: 440ms;">
                            03
                        </div>
                        <h4 class="font-heading text-lg text-white">SERTIFIKAT RESMI</h4>
                        <p class="text-xs text-blue-200 mt-1">Tuntaskan seluruh materi, tugas, dan evaluasi untuk mendapatkan sertifikat.</p>
                    </div>
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="{{ route('register') }}" class="rounded-full bg-[#FFCA00] hover:bg-[#F4BA00] text-[#0E2285] px-8 py-3.5 text-xs sm:text-sm font-black uppercase tracking-wider transition shadow-lg">
                        Gabung Kelas Sekarang
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================
         "BAGAIMANA KAMI MEMBANTU" (PROGRAM KELAS)
         ========================================== -->
    <section id="program" class="scroll-reveal py-20 sm:py-28 bg-white border-b-2 border-slate-900/10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
            
            <div class="text-center mb-16">
                <div class="inline-block mb-3">
                    <span class="highlight-marker font-heading text-sm sm:text-base tracking-wider px-3 py-1">
                        PROGRAM UNGGULAN
                    </span>
                </div>
                <h2 class="font-heading text-4xl sm:text-6xl text-[#0E2285] tracking-tight uppercase">
                    <span class="scroll-word-reveal" style="--delay: 50ms;">BAGAIMANA</span>
                    <span class="scroll-word-reveal" style="--delay: 140ms;">KAMI</span>
                    <span class="scroll-word-reveal" style="--delay: 230ms;">MEMBANTU</span>
                    <span class="scroll-word-reveal" style="--delay: 320ms;">ANDA</span>
                </h2>
                <p class="mt-4 text-slate-600 text-sm sm:text-base font-medium max-w-2xl mx-auto">
                    Pilihan kurikulum terstruktur yang disesuaikan dengan tahapan pertumbuhan usaha Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Card 1 -->
                <div class="scroll-card-smooth rounded-3xl border-4 border-slate-900 bg-white overflow-hidden shadow-[8px_8px_0px_0px_#1940E6] flex flex-col justify-between" style="--delay: 100ms;">
                    <div class="bg-[#1940E6] p-8 text-white">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="rounded-full bg-white/20 text-white text-xs font-bold px-3 py-1">Digital Marketing</span>
                            <span class="rounded-full bg-[#FFCA00] text-[#0E2285] text-xs font-black px-3 py-1">Paling Populer</span>
                        </div>
                        <h3 class="font-heading text-3xl sm:text-4xl leading-tight">KEWIRAUSAHAAN & PENJUALAN ONLINE</h3>
                        <p class="mt-2 text-xs sm:text-sm text-blue-100">Kuasai strategi promosi media sosial, optimasi foto produk, dan marketplace.</p>
                    </div>
                    <div class="p-6 sm:p-8 space-y-4">
                        <ul class="space-y-2.5 text-xs sm:text-sm font-bold text-slate-700">
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 180ms;">✓</span> Optimasi Tokopedia, Shopee, & TikTok Shop</li>
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 240ms;">✓</span> Copywriting dan Konten Promosi Efektif</li>
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 300ms;">✓</span> Bimbingan Praktik Pembuatan Campaign Iklan</li>
                        </ul>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500">Kuota Terbuka</span>
                            <a href="https://sipentol.dinkop-umkm.jatengprov.go.id/pendaftaran-publik" target="_blank" rel="noopener noreferrer" class="relative z-10 inline-flex items-center justify-center rounded-full bg-[#1940E6] hover:bg-[#0E2285] text-white px-6 py-2.5 text-xs font-black uppercase tracking-wider transition">
                                Ikuti Kelas
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="scroll-card-smooth rounded-3xl border-4 border-slate-900 bg-white overflow-hidden shadow-[8px_8px_0px_0px_#FFCA00] flex flex-col justify-between" style="--delay: 240ms;">
                    <div class="bg-[#0E2285] p-8 text-white">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="rounded-full bg-white/20 text-white text-xs font-bold px-3 py-1">Manajemen & Finansial</span>
                            <span class="rounded-full bg-[#FFCA00] text-[#0E2285] text-xs font-black px-3 py-1">Akselerasi Usaha</span>
                        </div>
                        <h3 class="font-heading text-3xl sm:text-4xl leading-tight">OPERASIONAL & KEUANGAN DIGITAL</h3>
                        <p class="mt-2 text-xs sm:text-sm text-blue-100">Pencatatan kas otomatis, standardisasi operasional, dan integrasi QRIS.</p>
                    </div>
                    <div class="p-6 sm:p-8 space-y-4">
                        <ul class="space-y-2.5 text-xs sm:text-sm font-bold text-slate-700">
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 320ms;">✓</span> Pembukuan Keuangan Digital dengan Aplikasi</li>
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 380ms;">✓</span> Standardisasi Manajemen Inventaris & SOP</li>
                            <li class="flex items-center gap-2"><span class="scroll-icon-pop text-emerald-500 font-black" style="--delay: 440ms;">✓</span> Persiapan Izin Usaha, NIB, & Sertifikasi Produk</li>
                        </ul>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500">Kuota Terbuka</span>
                            <a href="https://sipentol.dinkop-umkm.jatengprov.go.id/pendaftaran-publik" target="_blank" rel="noopener noreferrer" class="relative z-10 inline-flex items-center justify-center rounded-full bg-[#0E2285] hover:bg-[#1940E6] text-white px-6 py-2.5 text-xs font-black uppercase tracking-wider transition">
                                Ikuti Kelas
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================
         STATISTIK METRIK
         ========================================== -->
    <section class="scroll-reveal py-20 bg-[#1940E6] text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-5xl">
            <h2 class="font-heading text-4xl sm:text-6xl tracking-tight uppercase leading-tight">
                <span class="scroll-word-reveal" style="--delay: 50ms;">SEMUA</span>
                <span class="scroll-word-reveal" style="--delay: 110ms;">YANG</span>
                <span class="scroll-word-reveal" style="--delay: 170ms;">DIBUTUHKAN</span>
                <span class="scroll-word-reveal" style="--delay: 230ms;">BISNIS</span>
                <span class="scroll-word-reveal" style="--delay: 290ms;">ANDA,</span><br>
                <span class="scroll-word-reveal" style="--delay: 360ms;">TERSEDIA</span>
                <span class="scroll-word-reveal" style="--delay: 420ms;">DI</span>
                <span class="scroll-word-reveal text-[#FFCA00]" style="--delay: 480ms;">SINI</span>
            </h2>
            <p class="mt-4 text-blue-100 max-w-xl mx-auto text-sm sm:text-base font-medium">
                Data capaian dan kapasitas ekosistem Akademi Balatkop UKM Jawa Tengah.
            </p>

            <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="scroll-card-smooth rounded-2xl border-2 border-white/20 bg-white/10 p-6" style="--delay: 100ms;">
                    <p class="scroll-icon-pop font-heading text-4xl sm:text-5xl text-[#FFCA00]" style="--delay: 160ms;">{{ $stats['programs'] ?? '12' }}+</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-100 mt-1">Program</p>
                </div>
                <div class="scroll-card-smooth rounded-2xl border-2 border-white/20 bg-white/10 p-6" style="--delay: 200ms;">
                    <p class="scroll-icon-pop font-heading text-4xl sm:text-5xl text-[#FFCA00]" style="--delay: 260ms;">{{ $stats['classes'] ?? '48' }}+</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-100 mt-1">Kelas Aktif</p>
                </div>
                <div class="scroll-card-smooth rounded-2xl border-2 border-white/20 bg-white/10 p-6" style="--delay: 300ms;">
                    <p class="scroll-icon-pop font-heading text-4xl sm:text-5xl text-[#FFCA00]" style="--delay: 360ms;">{{ $stats['mentors'] ?? '24' }}+</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-100 mt-1">Mentor Ahli</p>
                </div>
                <div class="scroll-card-smooth rounded-2xl border-2 border-white/20 bg-white/10 p-6" style="--delay: 400ms;">
                    <p class="scroll-icon-pop font-heading text-4xl sm:text-5xl text-[#FFCA00]" style="--delay: 460ms;">{{ $stats['participants'] ?? '1.2K' }}+</p>
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-100 mt-1">Peserta Terdaftar</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         TESTIMONI PESERTA
         ========================================== -->
    <section id="testimoni" class="scroll-reveal py-20 bg-[#FEF8EA]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="text-center mb-12">
                <div class="inline-block mb-3">
                    <span class="highlight-marker font-heading text-sm sm:text-base tracking-wider px-3 py-1">
                        KISAH SUKSES
                    </span>
                </div>
                <h2 class="font-heading text-4xl sm:text-5xl text-[#0E2285] tracking-tight uppercase">
                    <span class="scroll-word-reveal" style="--delay: 50ms;">APA</span>
                    <span class="scroll-word-reveal" style="--delay: 140ms;">KATA</span>
                    <span class="scroll-word-reveal" style="--delay: 230ms;">ALUMNI</span>
                    <span class="scroll-word-reveal" style="--delay: 320ms;">PELATIHAN?</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($testimonials as $t)
                    <div class="scroll-card-smooth rounded-2xl border-2 border-slate-900 bg-white p-6 shadow-[5px_5px_0px_0px_#FFCA00]" style="--delay: 100ms;">
                        <div class="flex items-center text-amber-400 mb-3 text-xs">
                            @for ($i = 0; $i < ($t->rating ?? 5); $i++)
                                <i class="scroll-icon-pop fas fa-star" style="--delay: {{ 120 + ($i * 60) }}ms;"></i>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed italic mb-4">
                            "{{ $t->isi }}"
                        </p>
                        <div class="pt-3 border-t border-slate-100">
                            <p class="font-bold text-sm text-slate-900">{{ $t->user?->name ?? 'Alumni Balatkop' }}</p>
                            <p class="text-xs text-slate-500">{{ $t->user?->instansi ?? 'Wirausaha Jawa Tengah' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="scroll-card-smooth rounded-2xl border-2 border-slate-900 bg-white p-6 shadow-[5px_5px_0px_0px_#FFCA00]" style="--delay: 100ms;">
                        <div class="flex items-center text-amber-400 mb-3 text-xs">
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 120ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 180ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 240ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 300ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 360ms;"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed italic mb-4">
                            "Pelatihan digital marketing di Balatkop sangat aplikatif! Penjualan online produk batik saya naik lebih dari 200% dalam waktu tiga bulan."
                        </p>
                        <div class="pt-3 border-t border-slate-100">
                            <p class="font-bold text-sm text-slate-900">Rina Astuti</p>
                            <p class="text-xs text-slate-500">Batik Cantik, Surakarta</p>
                        </div>
                    </div>
                    <div class="scroll-card-smooth rounded-2xl border-2 border-slate-900 bg-white p-6 shadow-[5px_5px_0px_0px_#1940E6]" style="--delay: 220ms;">
                        <div class="flex items-center text-amber-400 mb-3 text-xs">
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 240ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 300ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 360ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 420ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 480ms;"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed italic mb-4">
                            "Pendampingan mentor sangat telaten. Mulai dari kemasan hingga pencatatan kas digital dipandu tahap demi tahap sampai mahir."
                        </p>
                        <div class="pt-3 border-t border-slate-100">
                            <p class="font-bold text-sm text-slate-900">Budi Hartono</p>
                            <p class="text-xs text-slate-500">Kopi Temanggung</p>
                        </div>
                    </div>
                    <div class="scroll-card-smooth rounded-2xl border-2 border-slate-900 bg-white p-6 shadow-[5px_5px_0px_0px_#FFCA00]" style="--delay: 340ms;">
                        <div class="flex items-center text-amber-400 mb-3 text-xs">
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 360ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 420ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 480ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 540ms;"></i>
                            <i class="scroll-icon-pop fas fa-star" style="--delay: 600ms;"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed italic mb-4">
                            "Platformnya mudah sekali dipakai lewat HP. Sertifikatnya juga sangat berguna untuk pengajuan izin dan pameran tingkat provinsi."
                        </p>
                        <div class="pt-3 border-t border-slate-100">
                            <p class="font-bold text-sm text-slate-900">Dewi Sartika</p>
                            <p class="text-xs text-slate-500">Olahan Keripik, Banyumas</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         CALL TO ACTION ENCY BLUE PRICING/ENROLLMENT CARD
         ========================================== -->
    <section class="scroll-reveal py-20 sm:py-28 bg-[#1940E6] text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-xl text-center">
            
            <div class="inline-block mb-3">
                <span class="highlight-marker font-heading text-sm sm:text-base tracking-wider px-3 py-1">
                    PENDAFTARAN TERBUKA
                </span>
            </div>

            <h2 class="font-heading text-4xl sm:text-6xl text-white tracking-tight uppercase leading-tight">
                <span class="scroll-word-reveal" style="--delay: 50ms;">DIKELOLA</span>
                <span class="scroll-word-reveal" style="--delay: 130ms;">UNTUK</span>
                <span class="scroll-word-reveal" style="--delay: 210ms;">ANDA,</span><br>
                <span class="scroll-word-reveal" style="--delay: 290ms;">BERSAMA</span>
                <span class="scroll-word-reveal text-[#FFCA00]" style="--delay: 370ms;">ANDA</span>
            </h2>

            <div class="scroll-card-smooth mt-10 rounded-3xl border-4 border-slate-900 bg-[#0E2285] p-8 sm:p-10 shadow-[8px_8px_0px_0px_#FFCA00] text-left" style="--delay: 120ms;">
                
                <div class="flex items-center justify-between pb-6 border-b border-white/20">
                    <div>
                        <span class="text-xs uppercase font-extrabold text-blue-200">BIAYA PELATIHAN</span>
                        <div class="font-heading text-5xl sm:text-6xl text-white mt-1">
                            Rp 0 <span class="text-xs font-sans font-bold text-[#FFCA00]">/ GRATIS</span>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#FFCA00] text-[#0E2285] font-black text-xs px-3.5 py-1 uppercase">
                        APBD Jateng
                    </span>
                </div>

                <div class="py-6 space-y-3 text-xs sm:text-sm font-bold text-blue-100">
                    <p class="flex items-center gap-2"><span class="scroll-icon-pop text-[#FFCA00]" style="--delay: 160ms;">✓</span> Akses seluruh modul video & bahan ajar digital</p>
                    <p class="flex items-center gap-2"><span class="scroll-icon-pop text-[#FFCA00]" style="--delay: 220ms;">✓</span> Sesi pendampingan tanya jawab bersama mentor</p>
                    <p class="flex items-center gap-2"><span class="scroll-icon-pop text-[#FFCA00]" style="--delay: 280ms;">✓</span> Sertifikat resmi kelulusan dari Balatkop UKM</p>
                    <p class="flex items-center gap-2"><span class="scroll-icon-pop text-[#FFCA00]" style="--delay: 340ms;">✓</span> Jaringan komunitas wirausaha se-Jawa Tengah</p>
                </div>

                <div class="pt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="block w-full text-center rounded-full bg-white hover:bg-slate-100 text-[#0E2285] font-black text-sm uppercase py-4 shadow-lg transition">
                            Masuk ke Dashboard Saya
                        </a>
                    @else
                        <a href="https://sipentol.dinkop-umkm.jatengprov.go.id/pendaftaran-publik" target="_blank" rel="noopener noreferrer" class="block w-full text-center rounded-full bg-white hover:bg-slate-100 text-[#0E2285] font-black text-sm uppercase py-4 shadow-lg transition">
                            Daftar Akun Sekarang - Gratis
                        </a>
                    @endauth
                </div>

                <div class="mt-6 text-center">
                    <span class="font-hand text-xl text-[#FFCA00]">
                        Kuota per angkatan terbatas untuk efektivitas belajar! ⚡
                    </span>
                </div>

            </div>

        </div>
    </section>

    <!-- ==========================================
         FOOTER
         ========================================== -->
    <footer id="kontak" class="scroll-reveal bg-[#0B1754] text-blue-200 py-14">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                
                <div>
                    <span class="font-heading text-2xl text-white tracking-wider block mb-3">BALATKOP EDU</span>
                    <p class="text-xs text-blue-300 leading-relaxed font-medium">
                        Platform e-learning resmi Balai Pelatihan Koperasi dan UKM Provinsi Jawa Tengah untuk pemberdayaan wirausaha yang berkelanjutan.
                    </p>
                </div>

                <div>
                    <h4 class="font-heading text-sm text-white tracking-wider uppercase mb-3">Navigasi Cepat</h4>
                    <ul class="space-y-2 text-xs font-semibold">
                        <li><a href="#" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#solusi" class="hover:text-white transition">Solusi Pembelajaran</a></li>
                        <li><a href="#program" class="hover:text-white transition">Program Pelatihan</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Pendaftaran Peserta</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading text-sm text-white tracking-wider uppercase mb-3">Kontak Resmi</h4>
                    <ul class="space-y-2 text-xs font-semibold text-blue-300">
                        <li>Email: balatkopukm.jateng@gmail.com</li>
                        <li>WhatsApp: +62 822-2004-0501</li>
                        <li>Semarang, Jawa Tengah, Indonesia</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading text-sm text-white tracking-wider uppercase mb-3">Kanal Informasi</h4>
                    <p class="text-xs text-blue-300 mb-3">Ikuti update kelas dan jadwal pelatihan:</p>
                    <div class="flex items-center gap-3">
                        <a href="https://www.instagram.com/balatkopukmjateng?igsh=MW1sNWpqNTdndHNmaA==" target="_blank" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#FFCA00] hover:text-[#0E2285] flex items-center justify-center transition">
                            <i class="fab fa-instagram text-xs"></i>
                        </a>
                        <a href="https://x.com/balatkopukmjtg?s=21" target="_blank" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#FFCA00] hover:text-[#0E2285] flex items-center justify-center transition">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>

            <div class="pt-8 border-t border-   white/10 text-center text-xs text-blue-300/80 font-medium">
                <p>&copy; 2026 Magang UNNES & Balatkop UKMK Provinsi Jawa Tengah. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- ==========================================
         SCRIPT ANIMASI SCROLL & NAVIGASI INTERAKTIF
         - Scroll Progress Bar (Scroll-driven)
         - Parallax Halus pada Maskot Balatkop
         - Scroll Reveal (IntersectionObserver)
         - Sticky Header Shadow & Nav Pill Active State
         - Scrollspy Otomatis Saat Halaman Di-scroll
         ========================================== -->
    <script>
        (function() {
            // 1. Scroll Progress Bar
            const progressBar = document.getElementById('scroll-progress');
            function updateScrollProgress() {
                if (!progressBar) return;
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const progress = docHeight > 0 ? (scrollTop / docHeight) : 0;
                progressBar.style.transform = 'scaleX(' + progress + ')';
            }

            // 2. Parallax Scrolling pada Maskot Balatkop
            const mascotImg = document.querySelector('img[alt*="Balatkop UKMK Jateng"]');
            let ticking = false;

            // 3. Floating Capsule Nav & Pill Active State
            const desktopNavLinks = document.querySelectorAll('.nav-pill');
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-pill');
            const capsuleNav = document.getElementById('desktop-capsule-nav');

            const activeDesktopClasses = ['bg-[#FFCA00]', 'text-slate-900', 'font-bold', 'shadow-sm', 'px-5', 'sm:px-6'];
            const inactiveDesktopClasses = ['text-white', 'hover:bg-[#FFCA00]', 'hover:text-slate-900', 'font-semibold', 'px-3.5', 'sm:px-4'];

            function setActiveNav(targetId) {
                desktopNavLinks.forEach(function(link) {
                    const matches = link.getAttribute('data-target') === targetId || link.getAttribute('href') === '#' + targetId;
                    if (matches) {
                        inactiveDesktopClasses.forEach(c => link.classList.remove(c));
                        activeDesktopClasses.forEach(c => link.classList.add(c));
                    } else {
                        activeDesktopClasses.forEach(c => link.classList.remove(c));
                        inactiveDesktopClasses.forEach(c => link.classList.add(c));
                    }
                });

                mobileNavLinks.forEach(function(link) {
                    const matches = link.getAttribute('data-target') === targetId || link.getAttribute('href') === '#' + targetId;
                    if (matches) {
                        link.classList.remove('text-white', 'hover:bg-[#FFCA00]', 'hover:text-slate-900');
                        link.classList.add('bg-[#FFCA00]', 'text-slate-900', 'font-extrabold');
                    } else {
                        link.classList.remove('bg-[#FFCA00]', 'text-slate-900', 'font-extrabold');
                        link.classList.add('text-white', 'hover:bg-[#FFCA00]', 'hover:text-slate-900');
                    }
                });
            }

            // 4. Sembunyikan Kapsul Navigasi ke Kiri Saat Scroll (Baik ke Bawah Maupun ke Atas)
            // Navigasi HANYA TETAP MUNCUL jika salah satu tombol navigasinya diklik atau di bagian paling atas
            let navForcedVisible = false;
            let isSmoothScrolling = false;
            let smoothScrollTimer = null;

            function updateNavScrollVisibility(scrollY) {
                if (!capsuleNav) return;

                // Jika tombol navigasi baru saja diklik, navbar TETAP MUNCUL
                if (navForcedVisible) {
                    capsuleNav.classList.remove('nav-hidden-left');
                    return;
                }

                // Di bagian paling atas halaman (hero), tampilkan navbar
                if (scrollY <= 50) {
                    capsuleNav.classList.remove('nav-hidden-left');
                } else {
                    // Saat scroll ke BAWAH maupun ke ATAS: navbar TETAP HILANG ke kiri
                    if (!isSmoothScrolling) {
                        capsuleNav.classList.add('nav-hidden-left');
                    }
                }
            }

            // Izinkan kursor yang didekatkan ke tepi atas layar (top edge <= 45px) untuk memunculkan navbar kembali
            document.addEventListener('mousemove', function(e) {
                if (!capsuleNav) return;
                if (e.clientY <= 45) {
                    capsuleNav.classList.remove('nav-hidden-left');
                } else if (!navForcedVisible && (window.scrollY || document.documentElement.scrollTop) > 50 && !isSmoothScrolling) {
                    capsuleNav.classList.add('nav-hidden-left');
                }
            });

            desktopNavLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    const target = this.getAttribute('data-target') || (this.getAttribute('href') || '').replace('#', '');
                    if (target) setActiveNav(target);

                    // Ketika salah satu tombol navigasi diklik: navbar TETAP MUNCUL (tidak hilang)
                    navForcedVisible = true;
                    isSmoothScrolling = true;
                    if (capsuleNav) {
                        capsuleNav.classList.remove('nav-hidden-left');
                    }

                    if (smoothScrollTimer) clearTimeout(smoothScrollTimer);
                    smoothScrollTimer = setTimeout(function() {
                        isSmoothScrolling = false;
                    }, 1500);
                });
            });

            // Ketika pengguna melakukan scroll manual kembali setelah melihat konten, sembunyikan navbar kembali
            window.addEventListener('wheel', function() {
                if (!isSmoothScrolling && navForcedVisible && (window.scrollY || document.documentElement.scrollTop) > 50) {
                    navForcedVisible = false;
                    if (capsuleNav) capsuleNav.classList.add('nav-hidden-left');
                }
            }, { passive: true });

            window.addEventListener('touchmove', function() {
                if (!isSmoothScrolling && navForcedVisible && (window.scrollY || document.documentElement.scrollTop) > 50) {
                    navForcedVisible = false;
                    if (capsuleNav) capsuleNav.classList.add('nav-hidden-left');
                }
            }, { passive: true });

            mobileNavLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    const target = this.getAttribute('data-target') || (this.getAttribute('href') || '').replace('#', '');
                    if (target) setActiveNav(target);
                });
            });

            // Mobile Nav Toggle
            const mobileBtn = document.getElementById('mobile-nav-toggle');
            const mobileNav = document.getElementById('mobile-hero-nav');
            const mobileIcon = document.getElementById('mobile-nav-icon');
            if (mobileBtn && mobileNav) {
                mobileBtn.addEventListener('click', function () {
                    const isOpen = !mobileNav.classList.contains('hidden');
                    mobileNav.classList.toggle('hidden', isOpen);
                    mobileBtn.setAttribute('aria-expanded', String(!isOpen));
                    if (mobileIcon) {
                        mobileIcon.className = isOpen ? 'fas fa-bars text-sm' : 'fas fa-times text-sm';
                    }
                });
                mobileNav.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        mobileNav.classList.add('hidden');
                        mobileBtn.setAttribute('aria-expanded', 'false');
                        if (mobileIcon) mobileIcon.className = 'fas fa-bars text-sm';
                    });
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !mobileNav.classList.contains('hidden')) {
                        mobileNav.classList.add('hidden');
                        mobileBtn.setAttribute('aria-expanded', 'false');
                        if (mobileIcon) mobileIcon.className = 'fas fa-bars text-sm';
                    }
                });
            }

            // Scrollspy Sections
            const sectionIds = ['beranda', 'tentang', 'program', 'solusi', 'testimoni', 'kontak'];
            const sectionElements = sectionIds.map(id => document.getElementById(id)).filter(Boolean);

            function updateScrollSpy() {
                const scrollY = window.scrollY || document.documentElement.scrollTop;

                // Scrollspy
                const scrollPos = scrollY + 160;
                let activeId = 'beranda';

                if ((window.innerHeight + scrollY) >= (document.documentElement.scrollHeight - 60)) {
                    activeId = 'kontak';
                } else {
                    for (let i = 0; i < sectionElements.length; i++) {
                        const sec = sectionElements[i];
                        const top = sec.offsetTop;
                        const height = sec.offsetHeight;
                        if (scrollPos >= top && scrollPos < top + height) {
                            activeId = sec.id;
                            break;
                        }
                    }
                }
                setActiveNav(activeId);
            }

            function onScroll() {
                const scrollY = window.scrollY || document.documentElement.scrollTop;
                updateScrollProgress();
                updateScrollSpy();
                updateNavScrollVisibility(scrollY);

                if (!ticking && mascotImg && window.innerWidth >= 768) {
                    window.requestAnimationFrame(function() {
                        const scrollY = window.scrollY || document.documentElement.scrollTop;
                        if (scrollY < 900) {
                            mascotImg.style.transform = 'translateY(' + (scrollY * 0.08) + 'px)';
                        }
                        ticking = false;
                    });
                    ticking = true;
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            updateScrollProgress();
            updateScrollSpy();

            // 4. Scroll Reveal dengan IntersectionObserver
            const revealElements = document.querySelectorAll('.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right, .scroll-card-smooth, .scroll-icon-pop, .scroll-word-reveal');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    root: null,
                    threshold: 0.1,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach(function(el) {
                    revealObserver.observe(el);
                });
            } else {
                revealElements.forEach(function(el) {
                    el.classList.add('is-visible');
                });
            }
        })();
    </script>
</body>
</html>