<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#0b2158] dark:text-gray-200 leading-tight">
            {{ __('Detail Kelas') }}
        </h2>
    </x-slot>

    <!-- Header Profiling Banner (Moodle style dark blue) -->
    <div class="bg-[#0b2158] px-4 py-8 sm:py-10 text-white sm:px-6 md:px-8 lg:px-12">
        <div class="max-w-7xl mx-auto space-y-4">
            <h1 class="flex items-center gap-3 text-2xl font-bold sm:text-3xl lg:text-4xl">
                <span class="text-white/60">&raquo;</span> 
                {{ $kelas->nama }} @if($kelas->program) ({{ $kelas->program->nama }}) @endif
            </h1>
            
            <div class="flex items-center gap-2 text-sm text-white/80 font-medium">
                <a href="{{ route('admin.dashboard') }}" class="hover:underline flex items-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </a>
                <span class="text-white/60">&rsaquo;</span>
                <a href="{{ route('admin.kelas.index') }}" class="hover:underline shrink-0">Manajemen Kelas</a>
                <span class="text-white/60">&rsaquo;</span>
                <span class="shrink-0 line-clamp-1">{{ \Illuminate\Support\Str::limit($kelas->nama, 30) }}</span>
            </div>
        </div>
    </div>

    <!-- Tabs Content -->
    <div x-data="{ tab: 'konten' }" class="min-h-screen bg-slate-50">
        <!-- Tabs Container -->
        <div class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto flex max-w-7xl gap-4 px-4 sm:px-6 md:px-8 lg:px-12 overflow-x-auto">
                <button @click="tab = 'konten'" :class="tab === 'konten' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Course Content</button>
                <button @click="tab = 'kelola'" :class="tab === 'kelola' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Kelola Kelas &amp; Upload</button>
                <button @click="tab = 'peserta'" :class="tab === 'peserta' ? 'border-b-2 border-sky-600 text-sky-700' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-4 text-sm font-semibold whitespace-nowrap">Peserta ({{ $kelas->enrollments->count() }})</button>
            </div>
        </div>

        <div class="h-full bg-slate-50 py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                @if (session('status'))
                    <div class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <p class="font-semibold">Periksa input berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- TAB KONTEN (PREVIEW PESERTA) -->
                <div x-show="tab === 'konten'">
                    @php
                        $materiPembelajaran = $kelas->materis->reject(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:'))->values();
                        $diskusiKelas = $kelas->materis->filter(fn ($materi) => str_starts_with(strtolower($materi->judul), 'diskusi:'))->values();
                    @endphp

                    <!-- General Section (Pengumuman/Diskusi) -->
                    <details class="group mb-5" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                            <div class="flex items-center gap-4">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                                <h2 class="text-xl font-medium tracking-tight">General</h2>
                            </div>
                        </summary>
                        
                        <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">       
                            <!-- Area Presensi -->
                            @if ($kelas->absensis->isEmpty())
                                <div class="text-sm text-slate-500 pl-11">Belum ada sesi presensi untuk kelas ini.</div>
                            @else
                                @foreach ($kelas->absensis as $session)
                                    <div class="flex items-start gap-4 p-2 transition hover:bg-slate-50 rounded-md">
                                        <div class="bg-emerald-100 text-emerald-600 p-2.5 rounded shadow-sm shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 py-1">
                                            <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">Pertemuan {{ $session->pertemuan }} · Daftar Hadir</h3>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Waktu sesi: {{ $session->mulai?->format('d M Y H:i') ?? '-' }}</p>
                                            <div class="mt-2">
                                                <a href="{{ route('admin.absensi.show', $session) }}" class="text-xs text-sky-600 hover:text-sky-700 font-medium">Lihat Detail & Rekap</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                            <hr class="border-slate-100">
                        
                            @if ($diskusiKelas->isEmpty())
                                <div class="text-sm text-slate-500 pl-11">Tidak ada diskusi general.</div>
                            @else
                                @foreach ($diskusiKelas as $diskusi)
                                    <div x-data="{ editing: false }" class="p-2 transition hover:bg-slate-50 rounded-md">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex items-start gap-4">
                                            <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 py-1">
                                                <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ str_replace('Diskusi: ', '', $diskusi->judul) }}</h3>
                                                <p class="text-sm font-semibold text-slate-600 mt-1">Deskripsi: <span class="font-normal">{{ $diskusi->deskripsi ?? $diskusi->isi }}</span></p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Dibuat: {{ $diskusi->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
                                            </div>
                                            <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                <button @click="editing = true" class="text-xs text-sky-600 hover:text-sky-700 font-medium">Edit</button>
                                                <form method="POST" action="{{ route('admin.kelas.materi.destroy', [$kelas, $diskusi]) }}" onsubmit="return confirm('Yakin ingin menghapus diskusi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium">Hapus</button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="bg-slate-100 p-4 rounded-md border border-slate-200 mt-2">
                                            <form method="POST" action="{{ route('admin.kelas.materi.update', [$kelas, $diskusi]) }}" class="grid gap-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="tipe" value="artikel">
                                                <input type="text" name="judul" value="{{ $diskusi->judul }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                <textarea name="isi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $diskusi->isi }}</textarea>
                                                <input type="number" name="pertemuan" value="{{ $diskusi->pertemuan }}" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="editing = false" class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                                                    <button type="submit" class="rounded bg-sky-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </details>

                    <!-- Pendahuluan Section (Materi) -->
                    <details class="group mb-5" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                            <div class="flex items-center gap-4">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                                <h2 class="text-xl font-medium tracking-tight">Pendahuluan (Materi Modul)</h2>
                            </div>
                        </summary>
                        
                        <div class="bg-white border-x border-[#f1f1f1] py-8 px-5 space-y-12">
                            @if ($materiPembelajaran->isEmpty())
                                <div class="text-sm text-slate-500 pl-11">Belum ada materi pembelajaran yang diunggah.</div>
                            @else
                                @foreach ($materiPembelajaran->sortBy('pertemuan') as $materi)
                                    <div x-data="{ editing: false }" class="mb-10 text-center relative group/materi">
                                        <!-- View Mode -->
                                        <div x-show="!editing">
                                            <!-- Action Buttons Absolute -->
                                            <div class="absolute right-0 top-0 flex items-center gap-2 opacity-0 group-hover/materi:opacity-100 transition-opacity bg-white/80 p-2 rounded shadow-sm">
                                                <button @click="editing = true" class="text-sm text-sky-600 hover:text-sky-700 font-medium px-2 border-r border-slate-300">Edit</button>
                                                <form method="POST" action="{{ route('admin.kelas.materi.destroy', [$kelas, $materi]) }}" onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm text-rose-600 hover:text-rose-700 font-medium px-2">Hapus</button>
                                                </form>
                                            </div>

                                            <h3 class="mb-6 text-xl font-bold uppercase tracking-wide text-slate-800">
                                                {{ $materi->judul }}
                                            </h3>

                                            @if(trim($materi->isi))
                                                <div class="mx-auto mb-6 max-w-4xl text-base leading-relaxed text-slate-600 bg-slate-50 rounded-md p-4 shadow-sm text-left">
                                                    {{ $materi->isi }}
                                                </div>
                                            @endif

                                            @php
                                                $fileUrl = $materi->file ? asset('storage/' . $materi->file) : null;
                                                $extension = $materi->file ? strtolower(pathinfo($materi->file, PATHINFO_EXTENSION)) : null;
                                                $youtubeVideoId = null;
                                                $youtubeSource = trim((string) ($materi->url ?: $materi->isi));

                                                if ($youtubeSource && preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $youtubeSource, $matches)) {
                                                    $youtubeVideoId = $matches[1];
                                                }
                                            @endphp

                                            @if ($youtubeVideoId)
                                                <div class="mx-auto max-w-4xl overflow-hidden rounded-md border border-slate-200 bg-black shadow-sm">
                                                    <iframe src="https://www.youtube.com/embed/{{ $youtubeVideoId }}" class="aspect-video w-full border-0" title="{{ $materi->judul }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                </div>
                                            @elseif ($materi->file)
                                                <div class="mx-auto max-w-4xl overflow-hidden rounded-md border border-slate-200 bg-slate-100 shadow-sm relative">
                                                    @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                        <img src="{{ $fileUrl }}" alt="{{ $materi->judul }}" class="w-full h-auto max-h-150 object-contain">
                                                    @elseif(in_array($extension, ['mp4', 'webm', 'ogg']))
                                                        <video controls class="w-full h-auto max-h-150 bg-black">
                                                            <source src="{{ $fileUrl }}" type="video/{{ $extension == 'mp4' ? 'mp4' : ($extension == 'webm' ? 'webm' : 'ogg') }}">
                                                        </video>
                                                    @elseif($extension == 'pdf')
                                                        <iframe src="{{ $fileUrl }}" class="w-full h-125 sm:h-150 border-0" title="{{ $materi->judul }}"></iframe>
                                                    @elseif(in_array($extension, ['ppt', 'pptx']))
                                                        <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($fileUrl) }}" class="w-full h-125 sm:h-150 border-0" title="{{ $materi->judul }}"></iframe>
                                                        <div class="border-t border-slate-200 bg-white px-4 py-3 text-center text-xs text-slate-500">
                                                            Jika preview tidak muncul, gunakan tombol buka file di bawah.
                                                        </div>
                                                    @else
                                                        <div class="flex flex-col items-center justify-center p-12 text-slate-500 gap-4">
                                                            <p class="text-sm font-medium">Format file ini membutuhkan aplikasi eksternal (Unduh untuk melihat).</p>
                                                            <a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center justify-center rounded bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                                                Unduh / Buka {{ strtoupper($extension) }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            @elseif ($materi->url)
                                                <div class="mx-auto max-w-4xl overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm">
                                                    <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700">
                                                        {{ $materi->url }}
                                                    </div>
                                                    <div class="px-4 py-6 text-center text-sm text-slate-500">
                                                        Tautan tersedia, tetapi tidak memiliki file untuk ditampilkan langsung.
                                                        <div class="mt-3">
                                                            <a href="{{ $materi->url }}" target="_blank" class="inline-flex items-center justify-center rounded bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">Buka Tautan</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="bg-slate-50 p-6 rounded-md border border-slate-200 max-w-4xl mx-auto mt-4 text-left shadow-sm">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Materi Pembelajaran</h4>
                                            <form method="POST" action="{{ route('admin.kelas.materi.update', [$kelas, $materi]) }}" enctype="multipart/form-data" class="grid gap-4">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Judul Materi</label>
                                                        <input type="text" name="judul" value="{{ $materi->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Pertemuan Ke-</label>
                                                        <input type="number" name="pertemuan" min="1" value="{{ $materi->pertemuan }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">Isi Materi</label>
                                                    <textarea name="isi" rows="4" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">{{ $materi->isi }}</textarea>
                                                </div>

                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Tipe</label>
                                                        <select name="tipe" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <option value="artikel" {{ $materi->tipe === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                                            <option value="link" {{ $materi->tipe === 'link' ? 'selected' : '' }}>Link</option>
                                                            <option value="video" {{ $materi->tipe === 'video' ? 'selected' : '' }}>Video</option>
                                                            <option value="pdf" {{ $materi->tipe === 'pdf' ? 'selected' : '' }}>PDF</option>
                                                            <option value="ppt" {{ $materi->tipe === 'ppt' ? 'selected' : '' }}>PPT</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Ganti File (Opsional)</label>
                                                        <input type="file" name="file" class="w-full rounded border border-slate-300 px-3 py-2 text-sm bg-white" accept=".pdf,.ppt,.pptx,.mp4,.mov,.avi,.wmv,.mkv">
                                                        <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti file lama.</p>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">URL YouTube / Link</label>
                                                    <input type="url" name="url" value="{{ $materi->url }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="https://www.youtube.com/watch?v=...">
                                                </div>

                                                <div class="flex justify-end gap-3 pt-4 border-t mt-2">
                                                    <button type="button" @click="editing = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 rounded hover:bg-slate-200 transition">Batal</button>
                                                    <button type="submit" class="rounded bg-sky-600 px-6 py-2 text-sm font-semibold text-white hover:bg-sky-700 transition shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="border-t border-slate-200 max-w-2xl mx-auto mb-10">
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </details>

                    <!-- Tugas Section -->
                    <details class="group mb-5" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between bg-[#f1f1f1] px-5 py-4 text-slate-800 shadow-sm transition hover:bg-[#e8e8e8]">
                            <div class="flex items-center gap-4">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 transition-transform group-open:rotate-180 text-slate-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                                <h2 class="text-xl font-medium tracking-tight">Tugas &amp; Evaluasi</h2>
                            </div>
                        </summary>
                        
                        <div class="bg-white border-x border-[#f1f1f1] py-4 px-5 space-y-5">
                            @if ($kelas->tugas->isEmpty())
                                <div class="text-sm text-slate-500 pl-11">Tidak ada modul tugas yang diberikan.</div>
                            @else
                                @foreach ($kelas->tugas as $tugas)
                                    <div x-data="{ editing: false }" class="transition border border-pink-200 bg-pink-50/30 rounded-md">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex flex-col sm:flex-row items-start gap-4 p-4">
                                            <div class="bg-pink-100 text-pink-600 p-2.5 rounded shadow-sm shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 w-full">
                                                <div class="flex items-start justify-between">
                                                    <h3 class="text-blue-800 text-base font-semibold leading-tight hover:underline cursor-pointer">{{ $tugas->judul }}</h3>
                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <button @click="editing = true" class="text-xs text-sky-600 hover:text-sky-700 font-medium px-2 border-r border-pink-200">Edit</button>
                                                        <form method="POST" action="{{ route('admin.kelas.tugas.destroy', [$kelas, $tugas]) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium px-1">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                                
                                                <p class="text-sm text-slate-700 mt-2">{{ $tugas->deskripsi }}</p>
                                                
                                                <div class="mt-3 flex items-center justify-between flex-wrap gap-2 text-xs font-medium border-t border-pink-200 pt-3">
                                                    <span class="text-rose-600">Tenggat Waktu: {{ \Illuminate\Support\Carbon::parse($tugas->deadline)->format('l, d F Y, H:i') }}</span>
                                                    <span class="text-slate-600">Terbuka: {{ $tugas->created_at?->format('l, d F Y, H:i') }}</span>
                                                </div>

                                                <div class="mt-3">
                                                    <a href="{{ route('admin.kelas.tugas.show', [$kelas, $tugas]) }}" class="inline-flex items-center rounded bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Nilai Pengumpulan</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="p-6 bg-white rounded-b-md border-t border-pink-200 shadow-inner">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Tugas</h4>
                                            <form method="POST" action="{{ route('admin.kelas.tugas.update', [$kelas, $tugas]) }}" class="grid gap-4">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Judul Tugas</label>
                                                        <input type="text" name="judul" value="{{ $tugas->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                                                        <select name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <option value="draft" {{ $tugas->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                            <option value="aktif" {{ $tugas->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                            <option value="selesai" {{ $tugas->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Tugas</label>
                                                    <textarea name="deskripsi" rows="3" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $tugas->deskripsi }}</textarea>
                                                </div>

                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Tenggat Waktu / Deadline</label>
                                                        <input type="datetime-local" name="deadline" value="{{ date('Y-m-d\TH:i', strtotime($tugas->deadline)) }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Nilai Maksimal</label>
                                                        <input type="number" name="nilai_maksimal" min="1" max="100" value="{{ $tugas->nilai_maksimal }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                </div>

                                                <div class="flex justify-end gap-3 mt-4 pt-4 border-t">
                                                    <button type="button" @click="editing = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 rounded hover:bg-slate-200 transition">Batal</button>
                                                    <button type="submit" class="rounded bg-sky-600 px-6 py-2 text-sm font-semibold text-white hover:bg-sky-700 transition shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </details>
                </div>

                <!-- TAB KELOLA / UPLOAD -->
                <div x-show="tab === 'kelola'" style="display: none;">
                    <div class="grid gap-6 lg:grid-cols-2">
                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Materi</h4>
                            <form method="POST" action="{{ route('admin.kelas.materi.store', $kelas) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul materi" required>
                                <textarea name="isi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Isi materi"></textarea>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="number" name="pertemuan" min="1" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertemuan" required>
                                    <select name="tipe" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="artikel">Artikel</option>
                                        <option value="link">Link</option>
                                        <option value="video">Video</option>
                                        <option value="pdf">PDF</option>
                                        <option value="ppt">PPT</option>
                                    </select>
                                    <input type="url" name="url" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="URL (opsional)">
                                </div>
                                <input type="file" name="file" class="rounded border border-slate-300 px-3 py-2 text-sm bg-white" accept=".pdf,.ppt,.pptx,.mp4,.mov,.avi,.wmv,.mkv">
                                <p class="text-xs text-slate-500">Upload file untuk materi PDF, PPT, atau video.</p>
                                <button type="submit" class="rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Materi</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Tugas</h4>
                            <form method="POST" action="{{ route('admin.kelas.tugas.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul tugas" required>
                                <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Deskripsi tugas"></textarea>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="datetime-local" name="deadline" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                    <input type="number" name="nilai_maksimal" min="1" max="1000" value="100" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="draft">Draft</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <button type="submit" class="rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Tugas</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Diskusi</h4>
                            <form method="POST" action="{{ route('admin.kelas.diskusi.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="topik" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Topik diskusi" required>
                                <textarea name="isi" rows="4" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertanyaan pemantik diskusi" required></textarea>
                                <input type="number" name="pertemuan" min="1" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Pertemuan" required>
                                <button type="submit" class="rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Publikasikan Diskusi</button>
                            </form>
                        </article>

                        <article class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                            <h4 class="text-xl font-semibold text-slate-900">Tambah Quiz</h4>
                            <form method="POST" action="{{ route('admin.kelas.quiz.store', $kelas) }}" class="mt-4 grid gap-3 [&_input]:bg-slate-50 [&_input]:text-slate-900 [&_input]:placeholder:text-slate-400 [&_textarea]:bg-slate-50 [&_textarea]:text-slate-900 [&_textarea]:placeholder:text-slate-400 [&_select]:bg-slate-50 [&_select]:text-slate-900">
                                @csrf
                                <input type="text" name="judul" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Judul quiz" required>
                                <textarea name="deskripsi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Deskripsi quiz"></textarea>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-700">Tipe Quiz</label>
                                    <select name="tipe" class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="pretest">Pretest</option>
                                        <option value="posttest">Post Test</option>
                                    </select>
                                </div>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <input type="number" name="waktu_pengerjaan" min="5" max="300" value="60" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" placeholder="Durasi (menit)" required>
                                    <input type="number" name="nilai_maksimal" min="1" max="1000" value="100" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                </div>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <input type="datetime-local" name="mulai" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                    <input type="datetime-local" name="selesai" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500">
                                    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                        <option value="draft">Draft</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <button type="submit" class="rounded bg-sky-600 px-4 py-2 mt-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Quiz</button>
                            </form>
                        </article>
                    </div>
                </div>

                <!-- TAB PESERTA -->
                <div x-show="tab === 'peserta'" style="display: none;">
                    <section class="rounded border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-bold text-slate-900">Peserta Kelas ({{ $kelas->enrollments->count() }})</h3>
                        <p class="text-sm text-slate-600 mt-1">Daftar peserta yang terdaftar pada kelas ini beserta statusnya.</p>
                        
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @forelse ($kelas->enrollments as $enrollment)
                                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-700 font-bold uppercase shrink-0">
                                            {{ substr($enrollment->peserta?->name ?? '?', 0, 2) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 truncate">{{ $enrollment->peserta?->name ?? 'Peserta Terhapus' }}</p>
                                            <p class="text-xs text-slate-500 truncate">{{ $enrollment->peserta?->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex justify-between items-center text-xs">
                                        <span class="text-slate-500">Status:</span>
                                        <span class="font-semibold px-2 py-1 rounded {{ $enrollment->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-8 text-center text-slate-500 border border-dashed border-slate-300 rounded-lg">
                                    Belum ada peserta yang mendaftar ke kelas ini.
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

