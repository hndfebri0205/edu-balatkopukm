@props(['quiz'])

<div x-data="{ showProofs: false }" class="pt-2 border-t border-slate-200">
    <button
        type="button"
        @click="showProofs = !showProofs"
        :aria-expanded="showProofs.toString()"
        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-3.5 py-2 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
    >
        <flux:icon name="photo" class="size-3.5 text-blue-700" aria-hidden="true" />
        <span>Bukti Pengerjaan Peserta ({{ $quiz->submissions->count() }})</span>
    </button>

    <div x-show="showProofs" style="display: none;" class="mt-3 space-y-2.5">
        @forelse ($quiz->submissions as $submission)
            @php
                $preview = $submission->mediaFilePreview();
            @endphp
            <div class="rounded-xl border border-slate-300 bg-white p-3 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-black text-slate-900 truncate">{{ $submission->peserta->name ?? 'Peserta' }}</p>
                        <p class="text-[11px] font-bold text-slate-500">
                            Diunggah: {{ $submission->submitted_at?->translatedFormat('d M Y, H:i') ?? $submission->created_at?->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>
                    @if ($preview && ($preview['exists'] ?? false))
                        <a
                            href="{{ $preview['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3 py-2 text-xs font-black text-slate-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                        >
                            <flux:icon name="arrow-top-right-on-square" class="size-3.5" aria-hidden="true" />
                            <span>Buka Bukti</span>
                        </a>
                    @endif
                </div>

                @if ($preview && ($preview['exists'] ?? false))
                    @if ($preview['kind'] === 'image')
                        <img
                            src="{{ $preview['url'] }}"
                            alt="Bukti {{ $quiz->judul }} oleh {{ $submission->peserta->name ?? 'Peserta' }}"
                            width="480"
                            height="200"
                            loading="lazy"
                            class="max-h-48 w-full rounded-lg border border-slate-200 bg-slate-50 object-contain"
                        >
                    @else
                        <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-800">
                            <span class="truncate">{{ $preview['name'] }}</span>
                            <span class="shrink-0 uppercase text-slate-600">
                                {{ strtoupper($preview['ext'] ?: 'FILE') }}{{ $preview['size'] ? ' · ' . $preview['size'] : '' }}
                            </span>
                        </div>
                    @endif
                @else
                    <p class="text-xs font-bold text-amber-800">Berkas bukti tidak ditemukan di penyimpanan server.</p>
                @endif
            </div>
        @empty
            <p class="text-xs font-bold text-slate-500">Belum ada peserta yang mengunggah bukti pengerjaan.</p>
        @endforelse
    </div>
</div>
