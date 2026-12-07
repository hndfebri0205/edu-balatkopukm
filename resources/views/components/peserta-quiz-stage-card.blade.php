@props([
    'kelas',
    'quiz',
])

@php
    $isPosttest = $quiz->tipe === 'posttest';
    $tipeShort = $isPosttest ? 'Post Test' : 'Pretest';
    $quizLink = $quiz->quiz_url ?? $quiz->url;
    $submission = $quiz->submissions->first();
    $proofPreview = $submission?->mediaFilePreview();
    $hasCardError = $errors->has('file') && (int) old('quiz_id') === (int) $quiz->id;

    $typeBadgeClass = $isPosttest ? 'bg-purple-200 text-slate-950' : 'bg-sky-200 text-slate-950';
    $statusBadgeClass = match ($quiz->status) {
        'aktif' => 'bg-emerald-300 text-slate-950',
        'selesai' => 'bg-slate-200 text-slate-800',
        default => 'bg-amber-200 text-slate-950',
    };
    $submitBtnClass = $isPosttest
        ? 'bg-purple-600 hover:bg-purple-500 text-white'
        : 'bg-blue-600 hover:bg-blue-500 text-white';
@endphp

<div
    x-data="{
        replacing: {{ $hasCardError ? 'true' : 'false' }},
        submitting: false,
        fileName: '',
        previewUrl: null,
        isImage: false,
        handleFileChange(event) {
            const file = event.target.files?.[0];
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            if (!file) {
                this.fileName = '';
                this.isImage = false;
                return;
            }
            this.fileName = file.name;
            this.isImage = file.type.startsWith('image/');
            if (this.isImage) {
                this.previewUrl = URL.createObjectURL(file);
            }
        },
        resetSelection() {
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = null;
            }
            this.fileName = '';
            this.isImage = false;
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        }
    }"
    :data-quiz-editing="replacing ? 'true' : 'false'"
    class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 sm:p-5 shadow-[2px_2px_0px_0px_#0f172a] space-y-4"
>
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
        <div class="min-w-0 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full border border-slate-900 {{ $typeBadgeClass }} px-2.5 py-0.5 text-[10px] font-black uppercase">
                    {{ $tipeShort }}
                </span>
                <span class="rounded-full border border-slate-900 {{ $statusBadgeClass }} px-2.5 py-0.5 text-[10px] font-black uppercase">
                    {{ ucfirst($quiz->status) }}
                </span>
                @if ($submission)
                    <span class="inline-flex items-center gap-1 rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-[10px] font-black uppercase text-slate-950">
                        <flux:icon name="check-circle" class="size-3" aria-hidden="true" />
                        <span>Bukti Terunggah</span>
                    </span>
                @endif
            </div>

            <h3 class="text-base font-black text-slate-900 leading-snug">{{ $quiz->judul }}</h3>

            @if ($quiz->deskripsi)
                <p class="whitespace-pre-line text-xs sm:text-sm font-medium leading-relaxed text-slate-700">{{ strip_tags($quiz->deskripsi) }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] font-bold text-slate-600">
                <span>Durasi: {{ $quiz->waktu_pengerjaan }} menit</span>
                <span>Nilai Maks: {{ $quiz->nilai_maksimal }} Poin</span>
                @if ($quiz->selesai)
                    <span>Batas: {{ $quiz->selesai->translatedFormat('d M Y, H:i') }}</span>
                @endif
            </div>
        </div>

        @if ($quizLink)
            <div class="shrink-0">
                <a
                    href="{{ $quizLink }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 px-4 py-2 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-all cursor-pointer"
                >
                    <flux:icon name="arrow-top-right-on-square" class="size-4" aria-hidden="true" />
                    <span>Kerjakan {{ $tipeShort }} (Buka Form)</span>
                </a>
            </div>
        @endif
    </div>

    @if ($submission)
        <div class="rounded-2xl border-2 border-slate-900 bg-emerald-50 p-4 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="space-y-0.5">
                    <p class="text-xs font-black text-emerald-950">Bukti pengerjaan telah dikirim</p>
                    <p class="text-[11px] font-bold text-emerald-800">
                        Diunggah pada {{ $submission->submitted_at?->translatedFormat('d M Y, H:i') ?? $submission->created_at?->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($proofPreview && ($proofPreview['exists'] ?? false))
                        <a
                            href="{{ $proofPreview['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-white hover:bg-slate-100 px-3.5 py-2 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                        >
                            <flux:icon name="arrow-top-right-on-square" class="size-3.5" aria-hidden="true" />
                            <span>Buka Bukti</span>
                        </a>
                    @endif
                    <button
                        type="button"
                        @click="replacing = !replacing; if (!replacing) resetSelection()"
                        :aria-expanded="replacing.toString()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3.5 py-2 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                    >
                        <flux:icon name="arrow-up-tray" class="size-3.5" aria-hidden="true" />
                        <span x-text="replacing ? 'Tutup Form' : 'Ganti Bukti'"></span>
                    </button>
                </div>
            </div>

            @if ($proofPreview && ($proofPreview['exists'] ?? false))
                @if ($proofPreview['kind'] === 'image')
                    <div class="overflow-hidden rounded-xl border border-slate-300 bg-white p-2">
                        <img
                            src="{{ $proofPreview['url'] }}"
                            alt="Bukti pengerjaan {{ $quiz->judul }}"
                            width="640"
                            height="280"
                            loading="lazy"
                            class="mx-auto max-h-64 w-full object-contain rounded-lg"
                        >
                    </div>
                @else
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-800">
                        <span class="truncate">{{ $proofPreview['name'] }}</span>
                        @if ($proofPreview['size'])
                            <span class="shrink-0 text-slate-500">{{ $proofPreview['size'] }}</span>
                        @endif
                    </div>
                @endif
            @else
                <p class="text-xs font-bold text-amber-800">Berkas bukti tidak ditemukan di penyimpanan server.</p>
            @endif
        </div>
    @endif

    <form
        x-show="replacing || {{ $submission ? 'false' : 'true' }}"
        @if ($submission && ! $hasCardError) style="display: none;" @endif
        method="POST"
        action="{{ route('peserta.kelas.quiz.complete', [$kelas, $quiz]) }}"
        enctype="multipart/form-data"
        @submit="submitting = true"
        class="rounded-2xl border-2 border-slate-900 bg-white p-4 space-y-3"
    >
        @csrf
        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

        <div class="space-y-1">
            <label for="quiz-proof-{{ $quiz->id }}" class="block text-xs font-black uppercase tracking-wider text-slate-900">
                {{ $submission ? 'Unggah Ulang Bukti Screenshot ' . $tipeShort : 'Unggah Bukti Screenshot Pengerjaan ' . $tipeShort }}
            </label>
            <p class="text-[11px] font-bold text-slate-600">
                Lampirkan screenshot bukti telah menyelesaikan {{ strtolower($tipeShort) }} (JPG, PNG, WEBP, atau PDF, maks. 10 MB) untuk membuka tahap berikutnya.
            </p>
        </div>

        <input
            x-ref="fileInput"
            id="quiz-proof-{{ $quiz->id }}"
            name="file"
            type="file"
            accept="image/jpeg,image/png,image/webp,application/pdf"
            required
            @change="handleFileChange($event)"
            class="block w-full rounded-xl border-2 border-dashed border-slate-900 bg-slate-50 p-2 text-xs font-bold text-slate-700 file:mr-3 file:cursor-pointer file:rounded-xl file:border-2 file:border-slate-900 file:bg-sky-200 file:px-3.5 file:py-2 file:text-xs file:font-black file:text-slate-950 hover:file:bg-sky-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
        >

        <div x-show="fileName !== ''" style="display: none;" class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 p-2.5">
            <p class="text-xs font-bold text-slate-800">
                File terpilih: <span x-text="fileName" class="text-blue-700"></span>
            </p>
            <img
                x-show="isImage && previewUrl"
                :src="previewUrl"
                alt="Pratinjau screenshot terpilih"
                width="480"
                height="200"
                class="max-h-48 w-full rounded-lg border border-slate-300 bg-white object-contain"
            >
        </div>

        @if ($hasCardError)
            <p role="alert" class="text-xs font-bold text-rose-700">
                {{ $errors->first('file') }}
            </p>
        @endif

        <div class="flex flex-wrap items-center gap-2 pt-1">
            <button
                type="submit"
                :disabled="submitting"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border-2 border-slate-900 {{ $submitBtnClass }} px-4 py-2 text-xs font-black shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-all cursor-pointer disabled:cursor-not-allowed disabled:opacity-60"
            >
                <flux:icon name="arrow-up-tray" class="size-4" aria-hidden="true" />
                <span x-show="!submitting">{{ $submission ? 'Perbarui Bukti ' . $tipeShort : 'Kirim Bukti & Selesaikan ' . $tipeShort }}</span>
                <span x-show="submitting" style="display: none;">Mengunggah bukti...</span>
            </button>

            @if ($submission)
                <button
                    type="button"
                    :disabled="submitting"
                    @click="replacing = false; resetSelection()"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-black text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Batal
                </button>
            @endif
        </div>
    </form>
</div>
