@php
    $author = $komentar->user;
    $authorName = $author?->name ?? 'Pengguna';
    $authorRole = $author?->role ?? 'peserta';
    $authorInitial = strtoupper(mb_substr($authorName, 0, 1));
    $avatarTone = match ($authorRole) {
        'admin' => 'bg-amber-200 text-slate-950',
        'mentor' => 'bg-emerald-200 text-slate-950',
        default => 'bg-sky-200 text-slate-950',
    };
    $roleBadgeTone = match ($authorRole) {
        'admin' => 'bg-amber-200 text-slate-950',
        'mentor' => 'bg-emerald-200 text-slate-950',
        default => 'bg-slate-200 text-slate-900',
    };
    $roleLabel = match ($authorRole) {
        'admin' => 'Admin',
        'mentor' => 'Mentor',
        default => 'Peserta',
    };
    $currentUser = Auth::user();
    $canModify = $currentUser && (
        $currentUser->role === 'admin'
        || ($currentUser->role === 'mentor' && $kelas->mentor_id === $currentUser->id)
        || $komentar->user_id === $currentUser->id
    );
    $childReplies = $childrenByParent->get((string) $komentar->id, collect());
    $parentComment = $komentar->parent_id
        ? (isset($commentsById) ? $commentsById->get($komentar->parent_id) : $komentar->parent)
        : null;
    $parentAuthorName = $parentComment?->user?->name;
    $parentExcerpt = $parentComment ? \Illuminate\Support\Str::limit(trim((string) $parentComment->komentar), 45) : null;
    $indentClass = $depth === 0 ? 'sm:ml-[58px] ml-2' : ($depth < 3 ? 'sm:ml-6 ml-3' : 'ml-2');
    $formattedReplyDate = $komentar->created_at?->copy()->locale('id')->translatedFormat('l, d M Y, H:i') ?? '-';
@endphp

<div id="komentar-{{ $komentar->id }}" x-data="{ replying: false, editing: false }" class="{{ $indentClass }} space-y-2">
    <div class="rounded-xl border-2 border-slate-900 border-l-[5px] border-l-blue-600 bg-slate-50/80 px-3.5 py-2.5 shadow-[2px_2px_0px_0px_#0f172a] space-y-1.5">
        <div class="flex items-start gap-2.5 min-w-0">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg border-2 border-slate-900 {{ $avatarTone }} text-[11px] font-black shadow-[1px_1px_0px_0px_#0f172a]" aria-hidden="true">
                {{ $authorInitial }}
            </span>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-1.5">
                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-tight">Re: {{ $topicTitle }}</h4>
                    <span class="rounded-full border border-slate-900 {{ $roleBadgeTone }} px-2 py-0 text-[9px] font-black uppercase leading-4">
                        {{ $roleLabel }}
                    </span>
                </div>
                <p class="text-[11px] font-bold text-slate-600 leading-snug">
                    oleh <span class="font-black text-slate-900">{{ $authorName }}</span>
                    <span>&middot;</span>
                    <span>{{ $formattedReplyDate }}</span>
                </p>
            </div>
        </div>

        @if ($komentar->parent_id && $parentAuthorName)
            <div class="sm:ml-9">
                <a href="#komentar-{{ $komentar->parent_id }}" class="inline-flex max-w-full items-center gap-1.5 rounded-lg border border-blue-300 bg-blue-50 px-2 py-0.5 text-[11px] font-bold text-blue-900 hover:bg-blue-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer">
                    <flux:icon name="arrow-uturn-left" class="size-3 shrink-0 text-blue-700" aria-hidden="true" />
                    <span class="truncate">Membalas komentar <span class="font-black">{{ $parentAuthorName }}</span>@if ($parentExcerpt): "{{ $parentExcerpt }}"@endif</span>
                </a>
            </div>
        @endif

        <div class="sm:ml-9 text-xs sm:text-sm font-semibold leading-snug text-slate-900 break-words">
            {!! $komentar->formattedKomentarHtml() !!}
        </div>

        <div class="sm:ml-9 flex flex-wrap items-center justify-end gap-1.5 pt-0.5">
            @if ($canModify)
                <button
                    type="button"
                    @click="editing = !editing; if (editing) replying = false"
                    :aria-expanded="editing.toString()"
                    class="inline-flex items-center gap-1 rounded-lg border border-slate-900 bg-sky-200 hover:bg-sky-300 px-2.5 py-0.5 text-[10px] font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                >
                    <flux:icon name="pencil-square" class="size-3" aria-hidden="true" />
                    <span x-text="editing ? 'Batal' : 'Edit'"></span>
                </button>

                <form method="POST" action="{{ route('diskusi.komentar.destroy', [$kelas, $diskusi, $komentar]) }}" class="inline" onsubmit="return confirm('Hapus tanggapan ini dari forum diskusi?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-slate-900 bg-rose-100 hover:bg-rose-200 px-2.5 py-0.5 text-[10px] font-black text-rose-950 shadow-[1px_1px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 cursor-pointer">
                        <flux:icon name="trash" class="size-3 text-rose-700" aria-hidden="true" />
                        <span>Hapus</span>
                    </button>
                </form>
            @endif

            <button
                type="button"
                @click="replying = !replying; if (replying) editing = false"
                :aria-expanded="replying.toString()"
                class="inline-flex items-center gap-1 rounded-lg border border-slate-900 bg-blue-600 hover:bg-blue-500 px-2.5 py-0.5 text-[10px] font-black text-white shadow-[1px_1px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
            >
                <flux:icon name="chat-bubble-left-ellipsis" class="size-3" aria-hidden="true" />
                <span x-text="replying ? 'Batal' : 'Balas'"></span>
            </button>
        </div>

        {{-- Form Edit Komentar Inline --}}
        @if ($canModify)
            <div x-show="editing" style="display: none;" class="sm:ml-9 pt-1">
                <form method="POST" action="{{ route('diskusi.komentar.update', [$kelas, $diskusi, $komentar]) }}" class="space-y-2 rounded-xl border-2 border-slate-900 bg-white p-3 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    @csrf
                    @method('PUT')
                    <textarea
                        name="komentar"
                        rows="2"
                        required
                        minlength="2"
                        maxlength="2000"
                        class="w-full rounded-xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs sm:text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >{{ $komentar->komentar }}</textarea>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="editing = false" class="rounded-lg border border-slate-900 bg-white hover:bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-800 cursor-pointer">Batal</button>
                        <button type="submit" class="rounded-lg border border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-3 py-1 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a] cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Form Balas Komentar Inline --}}
        <div x-show="replying" style="display: none;" class="sm:ml-9 pt-1">
            <form method="POST" action="{{ route('diskusi.komentar.store', [$kelas, $diskusi]) }}" class="space-y-2 rounded-xl border-2 border-slate-900 bg-white p-3 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                <label class="block text-[11px] font-black text-slate-800">
                    Membalas komentar {{ $authorName }}: <span class="font-semibold text-slate-600">"{{ \Illuminate\Support\Str::limit(trim((string) $komentar->komentar), 55) }}"</span>
                </label>
                <textarea
                    name="komentar"
                    rows="2"
                    required
                    minlength="2"
                    maxlength="2000"
                    placeholder="Tulis balasan Anda di sini..."
                    class="w-full rounded-xl border-2 border-slate-900 bg-slate-50 px-3 py-1.5 text-xs sm:text-sm font-bold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="replying = false" class="rounded-lg border border-slate-900 bg-white hover:bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-800 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg border border-slate-900 bg-blue-600 hover:bg-blue-500 px-3 py-1 text-xs font-black text-white shadow-[1px_1px_0px_0px_#0f172a] cursor-pointer">Kirim Balasan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($childReplies->isNotEmpty())
        <div class="space-y-2">
            @foreach ($childReplies as $child)
                @include('components.partials.diskusi-komentar-node', [
                    'kelas' => $kelas,
                    'diskusi' => $diskusi,
                    'komentar' => $child,
                    'topicTitle' => $topicTitle,
                    'commentsById' => $commentsById ?? collect(),
                    'childrenByParent' => $childrenByParent,
                    'depth' => $depth + 1,
                ])
            @endforeach
        </div>
    @endif
</div>
