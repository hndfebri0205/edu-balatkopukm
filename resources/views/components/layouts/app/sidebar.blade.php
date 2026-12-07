<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#F0F5FF] text-slate-900 antialiased font-sans">
        <flux:sidebar sticky stashable class="w-[18rem] sm:w-80 border-r-2 border-slate-900 bg-[#0F2447] text-white">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            @php
                $role = auth()->user()->role;

                $roleMeta = [
                    'admin' => [
                        'subtitle' => 'Admin Control Center',
                        'badge' => 'Admin',
                        'badgeColor' => 'bg-amber-300 text-slate-900',
                    ],
                    'mentor' => [
                        'subtitle' => 'Mentor Teaching Panel',
                        'badge' => 'Mentor',
                        'badgeColor' => 'bg-emerald-300 text-slate-900',
                    ],
                    'peserta' => [
                        'subtitle' => 'Peserta Learning Panel',
                        'badge' => 'Peserta',
                        'badgeColor' => 'bg-sky-300 text-slate-900',
                    ],
                ][$role] ?? [
                    'subtitle' => 'Learning Panel',
                    'badge' => ucfirst($role),
                    'badgeColor' => 'bg-blue-300 text-slate-900',
                ];
            @endphp

            <!-- Playful Claymorphic Logo Branding -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-5 group" wire:navigate>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-300 shadow-[3px_3px_0px_0px_#0f172a] group-hover:translate-x-[-1px] group-hover:translate-y-[-1px] transition-all">
                    <img src="/asset/bl.png" alt="Logo Akademi Balatkop" class="h-8 w-8 object-contain">
                </div>

                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xl font-black tracking-tight text-white">Akademi</span>
                        <span class="rounded-full border-2 border-slate-900 {{ $roleMeta['badgeColor'] }} px-2 py-0.2 text-[10px] font-black uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                            {{ $roleMeta['badge'] }}
                        </span>
                    </div>
                    <span class="text-[11px] font-bold text-sky-200 truncate block">{{ $roleMeta['subtitle'] }}</span>
                </div>
            </a>

            <!-- Navlist in Playful Style -->
            <flux:navlist variant="outline" class="mt-2 px-3.5 space-y-1">
                <flux:navlist.group heading="Platform" class="grid">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                       wire:navigate>
                        <flux:icon name="home" class="size-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-slate-950' : 'text-sky-300' }}" />
                        <span>Dashboard</span>
                    </a>
                </flux:navlist.group>

                @if (auth()->user()->role === 'admin')
                    <flux:navlist.group heading="Manajemen" class="mt-4 grid gap-1">
                        <a href="{{ route('admin.akun.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.akun.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="user" class="size-4 shrink-0 {{ request()->routeIs('admin.akun.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Akun Pengguna</span>
                        </a>
                        <a href="{{ route('admin.program.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.program.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="briefcase" class="size-4 shrink-0 {{ request()->routeIs('admin.program.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Program</span>
                        </a>
                        <a href="{{ route('admin.kelas.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.kelas.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="book-open" class="size-4 shrink-0 {{ request()->routeIs('admin.kelas.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Kelas</span>
                        </a>
                        <a href="{{ route('admin.absensi.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.absensi.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="check-circle" class="size-4 shrink-0 {{ request()->routeIs('admin.absensi.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Presensi</span>
                        </a>
                        <a href="{{ route('admin.materi.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.materi.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="document" class="size-4 shrink-0 {{ request()->routeIs('admin.materi.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Materi</span>
                        </a>
                        <a href="{{ route('admin.tugas.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.tugas.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="clipboard" class="size-4 shrink-0 {{ request()->routeIs('admin.tugas.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Tugas</span>
                        </a>
                        <a href="{{ route('admin.pengumuman.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.pengumuman.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="megaphone" class="size-4 shrink-0 {{ request()->routeIs('admin.pengumuman.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span class="flex-1 truncate">Pengumuman</span>
                            <x-sidebar-announcement-badge :count="$unreadAnnouncementsCount ?? 0" />
                        </a>
                        <a href="{{ route('admin.testimoni.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.testimoni.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="chat-bubble-bottom-center-text" class="size-4 shrink-0 {{ request()->routeIs('admin.testimoni.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Testimoni</span>
                        </a>
                        <a href="{{ route('admin.laporan.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('admin.laporan.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="chart-bar" class="size-4 shrink-0 {{ request()->routeIs('admin.laporan.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Monitoring</span>
                        </a>
                    </flux:navlist.group>
                @elseif (auth()->user()->canActAsMentor())
                    <flux:navlist.group heading="Fitur Mentor" class="mt-4 grid gap-1">
                        <a href="{{ route('mentor.kelas.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('mentor.kelas.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="book-open" class="size-4 shrink-0 {{ request()->routeIs('mentor.kelas.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Kelas Saya</span>
                        </a>
                        <a href="{{ route('mentor.absensi.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('mentor.absensi.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="check-circle" class="size-4 shrink-0 {{ request()->routeIs('mentor.absensi.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Presensi</span>
                        </a>
                        <a href="{{ route('mentor.pengumuman.index').'#pengumuman' }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('mentor.pengumuman.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="megaphone" class="size-4 shrink-0 {{ request()->routeIs('mentor.pengumuman.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span class="flex-1 truncate">Pengumuman</span>
                            <x-sidebar-announcement-badge :count="$unreadAnnouncementsCount ?? 0" />
                        </a>
                         <a href="{{ route('mentor.monitoring.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('mentor.monitoring.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                            wire:navigate>
                             <flux:icon name="chart-bar" class="size-4 shrink-0 {{ request()->routeIs('mentor.monitoring.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                             <span>Monitoring</span>
                         </a>
                    </flux:navlist.group>
                @elseif (auth()->user()->role === 'peserta')
                    <flux:navlist.group heading="Fitur Peserta" class="mt-4 grid gap-1">
                        <a href="{{ route('peserta.kelas.index').'#kelas-saya' }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('peserta.kelas.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="book-open" class="size-4 shrink-0 {{ request()->routeIs('peserta.kelas.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Kelas Saya</span>
                        </a>
                        <a href="{{ route('peserta.absensi.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('peserta.absensi.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="check-circle" class="size-4 shrink-0 {{ request()->routeIs('peserta.absensi.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Presensi</span>
                        </a>
                        <a href="{{ route('peserta.pengumuman.index').'#pengumuman' }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('peserta.pengumuman.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="megaphone" class="size-4 shrink-0 {{ request()->routeIs('peserta.pengumuman.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span class="flex-1 truncate">Pengumuman</span>
                            <x-sidebar-announcement-badge :count="$unreadAnnouncementsCount ?? 0" />
                        </a>
                        <a href="{{ route('peserta.testimonial.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border-2 border-slate-900 transition-all text-sm font-bold {{ request()->routeIs('peserta.testimonial.*') ? 'bg-sky-300 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'border-transparent text-blue-100 hover:border-slate-900 hover:bg-white/10 hover:text-white' }}"
                           wire:navigate>
                            <flux:icon name="chat-bubble-bottom-center-text" class="size-4 shrink-0 {{ request()->routeIs('peserta.testimonial.*') ? 'text-slate-950' : 'text-sky-300' }}" />
                            <span>Testimoni</span>
                        </a>
                    </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            <!-- User Card with Playful Claymorphism -->
            <div class="px-4 pb-5 pt-3">
                <div class="rounded-3xl border-2 border-slate-900 bg-[#16325C] p-4 shadow-[3px_3px_0px_0px_#0f172a]">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-300 text-sm font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                            {{ auth()->user()->initials() }}
                        </span>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                            <span class="inline-block mt-0.5 rounded-full border border-slate-900 bg-sky-200/90 px-2 py-0.2 text-[10px] font-bold text-slate-900 uppercase">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-3.5">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-rose-400 hover:bg-rose-300 px-4 py-2.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all"
                        >
                            <flux:icon name="arrow-right-start-on-rectangle" class="size-3.5 text-slate-950" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </flux:sidebar>

        <flux:header class="border-b-2 border-slate-900 bg-white/95 backdrop-blur-sm lg:hidden shadow-xs">
            <div class="relative inline-flex items-center">
                <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                @if (($unreadAnnouncementsCount ?? 0) > 0)
                    <span
                        data-mobile-announcement-indicator
                        aria-hidden="true"
                        class="pointer-events-none absolute right-0.5 top-0.5 size-2.5 rounded-full border border-slate-900 bg-amber-300"
                    ></span>
                    <span class="sr-only">Ada {{ $unreadAnnouncementsCount }} pengumuman belum dibaca</span>
                @endif
            </div>

            <div class="ml-3 flex min-w-0 flex-col">
                <span class="truncate text-sm font-black text-slate-900">Akademi Balatkop</span>
                <span class="truncate text-xs font-bold text-blue-700">{{ $roleMeta['subtitle'] }}</span>
            </div>

            <flux:spacer />

            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-xl border-2 border-slate-900 bg-sky-300 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    {{ auth()->user()->initials() }}
                </span>
            </div>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
