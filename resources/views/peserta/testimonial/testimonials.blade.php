<x-layouts.app>
<div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
    <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] mb-2">
                    Ulasan & Cerita Alumni
                </span>
                <h1 class="text-3xl font-black text-slate-900">Testimoni Saya</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 mt-1">Kirim testimoni untuk tampil di halaman landing page Akademi Balatkop.</p>
            </div>
            <a href="{{ route('peserta.dashboard') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50 transition">
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border-2 border-slate-900 bg-rose-100 p-4 text-xs font-bold text-rose-900 shadow-[3px_3px_0px_0px_#0f172a]">
                <p class="font-black">Periksa kembali form berikut:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
            <div class="mb-5">
                <h2 class="text-xl font-black text-slate-900">Tulis Testimoni Pelatihan</h2>
                <p class="text-xs font-medium text-slate-500">Nama dan instansi akan otomatis diambil dari profil akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('peserta.testimonial.store') }}" class="space-y-5">
                @csrf

                {{-- Interactive Star Rating 1-5 --}}
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-2">
                        Rating Bintang Pelatihan (Pilih 1 - 5 Bintang) <span class="text-rose-500">*</span>
                    </label>
                    <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 5) }}">
                    
                    <div class="flex items-center gap-2" id="star-container">
                        @for ($r = 1; $r <= 5; $r++)
                            <button
                                type="button"
                                class="star-btn cursor-pointer p-1 text-3xl sm:text-4xl leading-none transition-all duration-150 hover:scale-125 focus:outline-none"
                                data-val="{{ $r }}"
                                aria-label="Beri rating {{ $r }} bintang"
                            >
                                <span class="star-icon text-amber-400">★</span>
                            </button>
                        @endfor

                        <span class="ml-3 inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-100 px-3.5 py-1 text-xs font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]" id="rating-label">
                            <span id="rating-count" class="text-amber-700 font-black">5</span> Bintang Sempurna
                        </span>
                    </div>
                    <p class="mt-1.5 text-[11px] font-bold text-slate-500">Klik bintang untuk menentukan nilai kepuasan Anda (1 = Kurang Puas, 5 = Sangat Puas).</p>
                </div>

                {{-- Isi Testimoni --}}
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        Isi Testimoni & Kesan Belajar <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="isi" rows="4" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 text-sm font-semibold text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ceritakan pengalaman belajar dan manfaat pelatihan ini untuk usaha Anda..." required>{{ old('isi') }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                        Kirim Testimoni
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ratingInput = document.getElementById('rating-value');
        const ratingLabel = document.getElementById('rating-label');
        const ratingCount = document.getElementById('rating-count');
        const starButtons = document.querySelectorAll('.star-btn');

        const labelTexts = {
            1: '1 Bintang (Kurang Puas)',
            2: '2 Bintang (Cukup)',
            3: '3 Bintang (Baik)',
            4: '4 Bintang (Sangat Baik)',
            5: '5 Bintang Sempurna'
        };

        function updateStars(val) {
            val = parseInt(val, 10) || 5;
            ratingInput.value = val;
            if (ratingCount) ratingCount.textContent = val;
            if (ratingLabel) ratingLabel.textContent = labelTexts[val] || (val + ' Bintang');

            starButtons.forEach(btn => {
                const btnVal = parseInt(btn.getAttribute('data-val'), 10);
                const star = btn.querySelector('.star-icon');
                if (btnVal <= val) {
                    star.className = 'star-icon text-amber-400 drop-shadow-[0_2px_4px_rgba(251,191,36,0.5)]';
                    star.textContent = '★';
                } else {
                    star.className = 'star-icon text-slate-300';
                    star.textContent = '★';
                }
            });
        }

        // Initialize state
        updateStars(ratingInput.value || 5);

        // Click handler
        starButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const selectedVal = parseInt(this.getAttribute('data-val'), 10);
                updateStars(selectedVal);
            });

            // Hover preview
            btn.addEventListener('mouseenter', function () {
                const hoverVal = parseInt(this.getAttribute('data-val'), 10);
                starButtons.forEach(b => {
                    const bVal = parseInt(b.getAttribute('data-val'), 10);
                    const star = b.querySelector('.star-icon');
                    if (bVal <= hoverVal) {
                        star.className = 'star-icon text-amber-400';
                    } else {
                        star.className = 'star-icon text-slate-300';
                    }
                });
            });
        });

        // Reset hover on mouse leave
        const container = document.getElementById('star-container');
        if (container) {
            container.addEventListener('mouseleave', function () {
                updateStars(ratingInput.value);
            });
        }
    });
</script>
</x-layouts.app>
