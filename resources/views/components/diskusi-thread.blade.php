@props([
    'kelas',
    'diskusi',
    'canManage' => false,
    'updateRoute' => null,
    'destroyRoute' => null,
    'downloadUrl' => null,
    'markReadUrl' => null,
])

@php
    $topicTitle = preg_replace('/^Diskusi:\s*/i', '', $diskusi->judul) ?: $diskusi->judul;
    $creatorName = $diskusi->creator?->name ?? ($kelas->mentor?->name ?? 'Pengajar');
    $creatorRole = $diskusi->creator?->role ?? 'mentor';
    $creatorInitials = strtoupper(mb_substr($creatorName, 0, 1));
    $avatarBg = match ($creatorRole) {
        'admin' => 'bg-amber-200 text-slate-950',
        'mentor' => 'bg-emerald-200 text-slate-950',
        default => 'bg-sky-200 text-slate-950',
    };
    $roleBadgeBg = match ($creatorRole) {
        'admin' => 'bg-amber-200 text-slate-950',
        'mentor' => 'bg-emerald-200 text-slate-950',
        default => 'bg-sky-200 text-slate-950',
    };
    $roleLabel = $creatorRole === 'admin' ? 'Admin' : ($creatorRole === 'mentor' ? 'Mentor' : ucfirst($creatorRole));
    $comments = ($diskusi->diskusiKomentars ?? collect())->sortBy('created_at')->values();
    $commentsById = $comments->keyBy('id');
    $childrenByParent = $comments->groupBy(fn ($item) => $item->parent_id ? (string) $item->parent_id : 'root');
    $rootComments = $childrenByParent->get('root', collect());
    $isParticipantViewed = ! $canManage && ($diskusi->relationLoaded('accessLogs') && $diskusi->accessLogs->contains(fn ($log) => $log->viewed_at !== null));
    $formattedDate = $diskusi->created_at?->copy()->locale('id')->translatedFormat('l, d M Y, H:i') ?? '-';
@endphp

<article id="diskusi-{{ $diskusi->id }}" x-data="{ replying: false, editingTopic: false }" class="p-5 sm:p-6 space-y-5 bg-white">
    {{-- Header & Topik Utama --}}
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div class="flex items-start gap-3.5 min-w-0">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 {{ $avatarBg }} text-sm font-black shadow-[2px_2px_0px_0px_#0f172a]" aria-hidden="true">
                    {{ $creatorInitials }}
                </span>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($diskusi->pertemuan)
                            <span class="rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                                Pertemuan {{ $diskusi->pertemuan }}
                            </span>
                        @endif
                        <span class="rounded-full border border-slate-900 {{ $roleBadgeBg }} px-2.5 py-0.5 text-[10px] font-black uppercase">
                            {{ $roleLabel }}
                        </span>
                        @if ($isParticipantViewed)
                            <span class="rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-[10px] font-black text-slate-950">
                                ✓ Sudah berpartisipasi
                            </span>
                        @endif
                    </div>

                    <h3 class="text-base sm:text-lg font-black text-slate-900 leading-snug">{{ $topicTitle }}</h3>

                    <p class="text-xs font-bold text-slate-600">
                        oleh <span class="text-slate-900 font-black">{{ $creatorName }}</span>
                        <span>&middot;</span>
                        <span>{{ $formattedDate }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-1 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    <flux:icon name="chat-bubble-left-right" class="size-3.5 text-blue-700" aria-hidden="true" />
                    <span>{{ $comments->count() }} Tanggapan</span>
                </span>
            </div>
        </div>

        @if (trim((string) $diskusi->isi) !== '')
            <div class="sm:ml-[58px] py-1 text-base sm:text-lg font-bold leading-relaxed text-slate-900 break-words">
                {!! $diskusi->formattedIsiHtml() !!}
            </div>
        @endif

        @if ($diskusi->file || trim((string) $diskusi->url) !== '' || count($diskusi->mediaLinks()) > 0)
            <div class="sm:ml-[58px]">
                <x-media-preview :item="$diskusi" :collapsible="true" :open="true" :download-url="$downloadUrl" />
            </div>
        @endif

        {{-- Action Bar Topik --}}
        <div class="sm:ml-[58px] flex flex-wrap items-center justify-between gap-3 pt-3.5 border-t-2 border-slate-100">
            <span class="text-xs font-bold text-slate-500">
                Bagikan tanggapan atau pertanyaan Anda pada topik ini.
            </span>

            <div class="flex flex-wrap items-center gap-2">
                @if (! $canManage && $markReadUrl && ! $isParticipantViewed)
                    <a href="{{ $markReadUrl }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-emerald-300 hover:bg-emerald-200 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-all cursor-pointer">
                        <flux:icon name="check" class="size-3.5" aria-hidden="true" />
                        <span>Tandai Sudah Dibaca</span>
                    </a>
                @endif

                <button
                    type="button"
                    @click="replying = !replying; if (replying) editingTopic = false"
                    :aria-expanded="replying.toString()"
                    class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-all cursor-pointer"
                >
                    <flux:icon name="chat-bubble-left-ellipsis" class="size-3.5" aria-hidden="true" />
                    <span x-text="replying ? 'Tutup Balasan' : 'Balas'"></span>
                </button>

                @if ($canManage && $updateRoute)
                    <button
                        type="button"
                        @click="editingTopic = !editingTopic; if (editingTopic) replying = false"
                        :aria-expanded="editingTopic.toString()"
                        class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-all cursor-pointer"
                    >
                        <flux:icon name="pencil-square" class="size-3.5" aria-hidden="true" />
                        <span x-text="editingTopic ? 'Tutup Edit' : 'Edit Topik'"></span>
                    </button>
                @endif

                @if ($canManage && $destroyRoute)
                    <form method="POST" action="{{ $destroyRoute }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus topik diskusi ini beserta seluruh balasannya?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-100 hover:bg-rose-200 px-3.5 py-1.5 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 transition-all cursor-pointer">
                            <flux:icon name="trash" class="size-3.5 text-rose-700" aria-hidden="true" />
                            <span>Hapus</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Form Balas Topik --}}
        <div x-show="replying" style="display: none;" class="sm:ml-[58px]">
            <form method="POST" action="{{ route('diskusi.komentar.store', [$kelas, $diskusi]) }}" class="space-y-3 rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                @csrf
                <label class="block text-xs font-black uppercase tracking-wider text-slate-800">
                    Balas ke Topik "{{ $topicTitle }}"
                </label>
                <textarea
                    name="komentar"
                    rows="3"
                    required
                    minlength="2"
                    maxlength="2000"
                    placeholder="Tulis tanggapan atau tautan referensi..."
                    class="w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="replying = false" class="rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-3.5 py-1.5 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-4 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none cursor-pointer">
                        <flux:icon name="paper-airplane" class="size-3.5" aria-hidden="true" />
                        <span>Kirim Balasan</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Form Edit Topik Inline untuk Mentor & Admin --}}
        @if ($canManage && $updateRoute)
            <div x-show="editingTopic" style="display: none;" class="sm:ml-[58px]">
                <form method="POST" action="{{ $updateRoute }}" class="space-y-3 rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="tipe" value="artikel">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-700">Edit Topik Diskusi</p>
                    <input type="text" name="judul" value="{{ $diskusi->judul }}" class="w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                    <textarea name="isi" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs sm:text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>{{ $diskusi->isi }}</textarea>
                    <input type="number" name="pertemuan" min="1" value="{{ $diskusi->pertemuan }}" class="w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a]" required>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="editingTopic = false" class="rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-3.5 py-1.5 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a] cursor-pointer">Batal</button>
                        <button type="submit" class="rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-1.5 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] cursor-pointer">Simpan Topik</button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    {{-- Daftar Balasan Berjenjang --}}
    @if ($rootComments->isNotEmpty())
        <div class="space-y-2 pt-1">
            @foreach ($rootComments as $reply)
                @include('components.partials.diskusi-komentar-node', [
                    'kelas' => $kelas,
                    'diskusi' => $diskusi,
                    'komentar' => $reply,
                    'topicTitle' => $topicTitle,
                    'commentsById' => $commentsById,
                    'childrenByParent' => $childrenByParent,
                    'depth' => 0,
                ])
            @endforeach
        </div>
    @endif
</article>
