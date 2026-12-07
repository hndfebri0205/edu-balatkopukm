@props(['count' => 0])

@if ($count > 0)
    <span
        data-announcement-unread-badge
        class="ml-auto inline-flex min-w-5 items-center justify-center rounded-full border-2 border-slate-900 bg-amber-300 px-1.5 py-0.5 text-[11px] font-black leading-none text-slate-950 tabular-nums shadow-[1.5px_1.5px_0px_0px_#0f172a]"
    >
        {{ $count > 99 ? '99+' : $count }}
        <span class="sr-only">pengumuman belum dibaca</span>
    </span>
@endif
