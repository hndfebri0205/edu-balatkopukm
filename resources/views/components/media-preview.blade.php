@props([
    'item',
    'collapsible' => false,
    'open' => true,
    'downloadUrl' => null,
    'title' => null,
    'embedded' => false,
])

@php
    $filePreview = method_exists($item, 'mediaFilePreview') ? $item->mediaFilePreview() : null;
    $mediaLinks = method_exists($item, 'mediaLinks') ? $item->mediaLinks() : [];
    $itemTitle = $title ?? ($item->judul ?? 'Lampiran');
    $effectiveDownloadUrl = $downloadUrl ?: ($filePreview['url'] ?? null);
    $wrapperClasses = $embedded
        ? 'border-t border-slate-200 bg-white divide-y divide-slate-200'
        : 'mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white divide-y divide-slate-200';
@endphp

@if ($filePreview || count($mediaLinks) > 0)
    <div {{ $attributes->merge(['class' => $wrapperClasses]) }}>
        @if ($filePreview)
            @php
                $fileExists = $filePreview['exists'] ?? true;
            @endphp
            <div x-data="{ open: {{ $open ? 'true' : 'false' }} }">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50/90 px-4 py-2.5">
                    <div class="flex min-w-0 flex-1 items-center gap-2">
                        <span class="shrink-0 rounded-md border border-slate-300 bg-sky-100 px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide text-slate-900">
                            {{ strtoupper($filePreview['ext'] ?: 'FILE') }}
                        </span>
                        <span class="truncate text-xs font-bold text-slate-900" title="{{ $filePreview['name'] }}">
                            {{ $filePreview['name'] }}
                        </span>
                        @if ($filePreview['size'])
                            <span class="shrink-0 text-[11px] font-semibold text-slate-600">({{ $filePreview['size'] }})</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                        @if ($collapsible && $fileExists)
                            <button
                                type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                class="inline-flex min-h-[30px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 transition-colors hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                            >
                                <flux:icon name="eye" class="size-3.5 text-slate-600" aria-hidden="true" />
                                <span x-text="open ? 'Sembunyikan' : 'Pratinjau'"></span>
                            </button>
                        @endif
                        @if ($fileExists)
                            <a
                                href="{{ $filePreview['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[30px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-800 transition-colors hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                            >
                                <flux:icon name="arrow-top-right-on-square" class="size-3.5" aria-hidden="true" />
                                <span>Tab Baru</span>
                            </a>
                            <a
                                href="{{ $effectiveDownloadUrl }}"
                                @if (! $downloadUrl) download @endif
                                class="inline-flex min-h-[30px] items-center gap-1 rounded-lg border border-slate-900 bg-sky-200 px-2.5 py-1 text-[11px] font-bold text-slate-950 transition-colors hover:bg-sky-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                            >
                                <flux:icon name="arrow-down-tray" class="size-3.5" aria-hidden="true" />
                                <span>Unduh</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div x-show="open" class="border-t border-slate-200 bg-white">
                    @if (! $fileExists || $filePreview['kind'] === 'missing')
                        <div class="flex flex-col items-center justify-center gap-1.5 px-4 py-5 text-center">
                            <flux:icon name="exclamation-triangle" class="size-6 text-amber-600" aria-hidden="true" />
                            <p class="text-xs font-semibold text-slate-700">
                                Berkas lampiran tidak ditemukan di penyimpanan server.
                            </p>
                        </div>
                    @elseif ($filePreview['kind'] === 'image')
                        <img
                            src="{{ $filePreview['url'] }}"
                            alt="Lampiran {{ $itemTitle }}"
                            loading="lazy"
                            class="block mx-auto max-h-[420px] w-full bg-slate-50 object-contain"
                        >
                    @elseif ($filePreview['kind'] === 'pdf')
                        <iframe
                            src="{{ $filePreview['url'] }}"
                            title="Pratinjau PDF {{ $itemTitle }}"
                            loading="lazy"
                            class="block h-96 sm:h-[460px] w-full border-0 bg-white"
                        ></iframe>
                    @elseif ($filePreview['kind'] === 'video')
                        @php
                            $videoMime = match ($filePreview['ext']) {
                                'mp4' => 'video/mp4',
                                'webm' => 'video/webm',
                                'ogg' => 'video/ogg',
                                'mov' => 'video/quicktime',
                                default => 'video/mp4',
                            };
                        @endphp
                        <video controls preload="metadata" class="block max-h-[420px] w-full bg-slate-950">
                            <source src="{{ $filePreview['url'] }}" type="{{ $videoMime }}">
                            @if ($filePreview['ext'] === 'mov')
                                <source src="{{ $filePreview['url'] }}" type="video/mp4">
                            @endif
                        </video>
                    @elseif (in_array($filePreview['kind'], ['text', 'office_text'], true) && $filePreview['text'] !== null)
                        <div class="bg-slate-50/40 px-4 py-3.5">
                            <p class="mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Pratinjau Isi {{ strtoupper($filePreview['ext']) }}
                            </p>
                            @if ($filePreview['text'] === '')
                                <p class="text-xs font-medium italic text-slate-500">Berkas teks ini kosong.</p>
                            @else
                                <pre class="max-h-80 overflow-y-auto whitespace-pre-wrap break-words font-sans text-xs sm:text-sm font-medium leading-relaxed text-slate-800">{{ $filePreview['text'] }}</pre>
                            @endif
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center gap-1.5 px-4 py-5 text-center">
                            <flux:icon name="document" class="size-6 text-slate-500" aria-hidden="true" />
                            <p class="text-xs font-medium text-slate-600">
                                Format .{{ $filePreview['ext'] ?: 'file' }} tidak dapat dipratinjau langsung di browser. Gunakan tombol Tab Baru atau Unduh di atas untuk membuka isinya.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @foreach ($mediaLinks as $link)
            @php
                $badgeClasses = match ($link['kind']) {
                    'youtube' => 'border-rose-300 bg-rose-100 text-rose-900',
                    'gdrive' => 'border-amber-300 bg-amber-100 text-amber-900',
                    default => 'border-emerald-300 bg-emerald-100 text-emerald-900',
                };
            @endphp
            <div x-data="{ open: {{ $open ? 'true' : 'false' }} }">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50/90 px-4 py-2.5">
                    <div class="flex min-w-0 flex-1 items-center gap-2">
                        <span class="shrink-0 rounded-md border px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $badgeClasses }}">
                            {{ $link['host'] }}
                        </span>
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="truncate text-xs font-semibold text-blue-700 underline hover:text-blue-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                        >
                            {{ $link['url'] }}
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                        @if ($collapsible && $link['embed_url'])
                            <button
                                type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                class="inline-flex min-h-[30px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 transition-colors hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                            >
                                <flux:icon name="eye" class="size-3.5 text-slate-600" aria-hidden="true" />
                                <span x-text="open ? 'Sembunyikan' : 'Pratinjau'"></span>
                            </button>
                        @endif
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[30px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-800 transition-colors hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                        >
                            <flux:icon name="arrow-top-right-on-square" class="size-3.5" aria-hidden="true" />
                            <span>Buka Tautan</span>
                        </a>
                    </div>
                </div>

                @if ($link['kind'] === 'youtube' && $link['embed_url'])
                    <div x-show="open" class="aspect-video w-full border-t border-slate-200 bg-slate-950">
                        <iframe
                            src="{{ $link['embed_url'] }}"
                            title="Video YouTube {{ $itemTitle }}"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen
                            class="h-full w-full border-0"
                        ></iframe>
                    </div>
                @elseif ($link['kind'] === 'gdrive' && $link['embed_url'])
                    <div x-show="open" class="border-t border-slate-200 bg-white">
                        <iframe
                            src="{{ $link['embed_url'] }}"
                            title="Pratinjau {{ $link['host'] }} {{ $itemTitle }}"
                            loading="lazy"
                            class="block h-96 sm:h-[440px] w-full border-0 bg-white"
                        ></iframe>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
