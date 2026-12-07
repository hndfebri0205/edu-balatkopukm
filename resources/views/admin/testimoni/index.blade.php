<x-layouts.app>
<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
    <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">
        <!-- Header Banner Claymorphic Blue -->
        <div class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
            <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full border-2 border-slate-900 bg-sky-400/30"></div>
            <div class="pointer-events-none absolute right-24 bottom-2 h-20 w-20 rounded-full border-2 border-slate-900 bg-amber-300/30"></div>

            <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                        <flux:icon name="chat-bubble-bottom-center-text" class="size-3.5" />
                        <span>Admin · Testimoni</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Testimoni Peserta</h1>
                    <p class="max-w-2xl text-sm sm:text-base font-medium text-sky-100">
                        Kelola ulasan, masukan, dan rating yang diberikan oleh para peserta pelatihan Akademi Balatkop UKM.
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white/90 hover:bg-white px-5 py-3 text-xs font-black text-slate-900 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                        <span>Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        @if ($editingTestimonial)
            <!-- Form Edit Testimoni Claymorphic -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a]">
                <div class="mb-6 flex items-center justify-between border-b-2 border-slate-900 pb-4">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Edit Ulasan Testimoni</h2>
                        <p class="text-xs font-bold text-slate-500">Perbaiki isi kalimat atau rating bintang ulasan peserta.</p>
                    </div>
                    <a href="{{ route('admin.testimoni.index') }}" class="rounded-xl border-2 border-slate-900 bg-rose-100 px-3 py-1.5 text-xs font-black text-rose-800 shadow-[2px_2px_0px_0px_#0f172a]">
                        Batal edit
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.testimoni.update', $editingTestimonial) }}" class="grid gap-5 md:grid-cols-2">
                    @csrf
                    @method('PUT')

                    <label class="block md:col-span-2">
                        <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Nama Peserta</span>
                        <input value="{{ $editingTestimonial?->user?->name ?? '-' }}" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-200 px-4 py-2.5 text-sm font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a]" disabled>
                    </label>

                    <label class="block">
                        <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Rating Bintang</span>
                        <select name="rating" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                            @for ($rating = 1; $rating <= 5; $rating++)
                                <option value="{{ $rating }}" @selected(old('rating', $editingTestimonial?->rating ?? 5) == $rating)>⭐ {{ $rating }} Bintang</option>
                            @endfor
                        </select>
                    </label>

                    <label class="block md:col-span-2">
                        <span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Isi Testimoni</span>
                        <textarea name="isi" rows="4" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>{{ old('isi', $editingTestimonial?->isi) }}</textarea>
                    </label>

                    <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                        <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            Simpan Perubahan Testimoni
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Card List Testimoni Claymorphic -->
        <div class="rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a] overflow-hidden">
            <div class="flex items-center justify-between border-b-2 border-slate-900 bg-slate-50 px-6 py-5">
                <div>
                    <h2 class="text-lg font-black text-slate-900">Daftar Testimoni Peserta</h2>
                    <p class="text-xs font-bold text-slate-500">Semua ulasan yang masuk dari portal peserta</p>
                </div>
                <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                    {{ $testimonials->count() }} Ulasan
                </span>
            </div>
            <div class="divide-y-2 divide-slate-100">
                @forelse ($testimonials as $testimonial)
                    <div class="p-6 hover:bg-sky-50/40 transition-colors">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="max-w-3xl space-y-2">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-2xl border-2 border-slate-900 bg-amber-300 text-sm font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
                                        {{ substr($testimonial->user?->name ?? 'U', 0, 1) }}
                                    </span>
                                    <div>
                                        <h3 class="text-base font-black text-slate-900">{{ $testimonial->user?->name }}</h3>
                                        <p class="text-xs font-bold text-blue-700">{{ $testimonial->user?->instansi ?? ucfirst($testimonial->user?->role ?? 'Peserta') }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2 pt-1 text-xs">
                                    <span class="rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-0.5 text-[11px] font-black text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">
                                        ⭐ {{ $testimonial->rating }} / 5 Bintang
                                    </span>
                                    <span class="rounded-full border-2 border-slate-900 bg-slate-100 px-3 py-0.5 text-[11px] font-black text-slate-800 shadow-[1px_1px_0px_0px_#0f172a]">
                                        Dibuat {{ $testimonial->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm font-medium leading-relaxed text-slate-700 whitespace-pre-line pt-1">"{{ $testimonial->isi }}"</p>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a href="{{ route('admin.testimoni.index', ['edit' => $testimonial->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 hover:bg-sky-300 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                    <flux:icon name="pencil-square" class="size-3.5" />
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.testimoni.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-rose-200 hover:bg-rose-300 px-3.5 py-1.5 text-xs font-black text-rose-950 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
                                        <flux:icon name="trash" class="size-3.5" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm font-bold text-slate-500">
                        Belum ada testimoni dari peserta.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
