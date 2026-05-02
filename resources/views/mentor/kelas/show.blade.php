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
                <a href="{{ route('mentor.dashboard') }}" class="hover:underline flex items-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </a>
                <span class="text-white/60">&rsaquo;</span>
                <a href="{{ route('mentor.kelas.index') }}" class="hover:underline shrink-0">My courses</a>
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
                                                <form method="POST" action="{{ route('mentor.kelas.materi.destroy', [$kelas, $diskusi]) }}" onsubmit="return confirm('Yakin ingin menghapus diskusi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium">Hapus</button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="bg-slate-100 p-4 rounded-md border border-slate-200 mt-2">
                                            <form method="POST" action="{{ route('mentor.kelas.materi.update', [$kelas, $diskusi]) }}" class="grid gap-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="tipe" value="artikel">
                                                <input type="text" name="judul" value="{{ $diskusi->judul }}" class="rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                <textarea name="isi" rows="3" class="rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $diskusi->isi }}</textarea>
                                                <input type="number" name="pertemuan" value="{{ $diskusi->pertemuan }}" class="rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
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
                                    <div x-data="{ editing: false }" class="mb-6 p-2 rounded-md hover:bg-slate-50 transition">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex items-start gap-4">
                                            <div class="bg-orange-100 text-orange-500 p-2.5 rounded shadow-sm shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                                </svg>
                                            </div>

                                            <div class="flex-1 py-1 min-w-0">
                                                <h3 class="text-blue-800 text-sm font-semibold leading-tight hover:underline cursor-pointer truncate">{{ $materi->judul }}</h3>
                                                <p class="text-xs text-slate-600 mt-1 truncate">{{ Str::limit($materi->isi ?? '-', 140) }}</p>
                                                <div class="flex items-center gap-3 text-[11px] text-slate-500 mt-1">
                                                    <span>Dibuat: {{ $materi->created_at?->format('d M Y') ?? '-' }}</span>
                                                    @if($materi->pertemuan)
                                                        <span>• Pertemuan {{ $materi->pertemuan }}</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex flex-col items-end gap-2 shrink-0 pt-1">
                                                <div class="flex items-center gap-2">
                                                    @if($materi->file)
                                                        @php $ext = strtolower(pathinfo($materi->file, PATHINFO_EXTENSION)); @endphp
                                                        @if($ext === 'pdf')
                                                            <a href="{{ asset('storage/' . $materi->file) }}" target="_blank" class="text-xs bg-slate-100 px-2 py-1 rounded text-slate-700 hover:bg-slate-200">Buka PDF</a>
                                                        @else
                                                            <a href="{{ asset('storage/' . $materi->file) }}" target="_blank" class="text-xs bg-slate-100 px-2 py-1 rounded text-slate-700 hover:bg-slate-200">Unduh</a>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <button @click="editing = true" class="text-xs text-sky-600 hover:text-sky-700 font-medium">Edit</button>
                                                    <form method="POST" action="{{ route('mentor.kelas.materi.destroy', [$kelas, $materi]) }}" onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-medium">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                         @if ($materi->file)
                                                @php
                                                    $fileUrl = asset('storage/' . $materi->file);
                                                    $extension = strtolower(pathinfo($materi->file, PATHINFO_EXTENSION));
                                                @endphp
                                                <div class="mx-auto max-w-4xl overflow-hidden rounded-md border border-slate-200 bg-slate-100 shadow-sm relative">
                                                    @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                        <img src="{{ $fileUrl }}" alt="{{ $materi->judul }}" class="w-full h-auto max-h-150 object-contain">
                                                    @elseif(in_array($extension, ['mp4', 'webm', 'ogg']))
                                                        <video controls class="w-full h-auto max-h-150 bg-black">
                                                            <source src="{{ $fileUrl }}" type="video/{{ $extension == 'mp4' ? 'mp4' : ($extension == 'webm' ? 'webm' : 'ogg') }}">
                                                        </video>
                                                    @elseif($extension == 'pdf')
                                                        <iframe src="{{ $fileUrl }}" class="w-full h-125 sm:h-150 border-0" title="{{ $materi->judul }}"></iframe>
                                                    @else
                                                        <div class="flex flex-col items-center justify-center p-12 text-slate-500 gap-4">
                                                            <p class="text-sm font-medium">Format file ini membutuhkan aplikasi eksternal (Unduh untuk melihat).</p>
                                                            <a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center justify-center rounded bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                                                Unduh / Buka {{ strtoupper($extension) }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="bg-slate-50 p-6 rounded-md border border-slate-200 max-w-4xl mx-auto mt-4 text-left shadow-sm">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Materi Pembelajaran</h4>
                                            <form method="POST" action="{{ route('mentor.kelas.materi.update', [$kelas, $materi]) }}" enctype="multipart/form-data" class="grid gap-4">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Judul Materi</label>
                                                        <input type="text" name="judul" value="{{ $materi->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Pertemuan Ke-</label>
                                                        <input type="number" name="pertemuan" min="1" value="{{ $materi->pertemuan }}" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">Isi Materi</label>
                                                    <textarea name="isi" rows="4" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500">{{ $materi->isi }}</textarea>
                                                </div>

                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Tipe</label>
                                                        <select name="tipe" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <option value="artikel" {{ $materi->tipe === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                                            <option value="link" {{ $materi->tipe === 'link' ? 'selected' : '' }}>Link</option>
                                                            <option value="video" {{ $materi->tipe === 'video' ? 'selected' : '' }}>Video</option>
                                                            <option value="pdf" {{ $materi->tipe === 'pdf' ? 'selected' : '' }}>PDF</option>
                                                            <option value="ppt" {{ $materi->tipe === 'ppt' ? 'selected' : '' }}>PPT</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Ganti File (Opsional)</label>
                                                        <input type="file" name="file" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm bg-white" accept=".pdf,.ppt,.pptx,.mp4,.mov,.avi,.wmv,.mkv">
                                                        <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti file lama.</p>
                                                    </div>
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
                                                        <form method="POST" action="{{ route('mentor.kelas.tugas.destroy', [$kelas, $tugas]) }}" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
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
                                                    <a href="{{ route('mentor.kelas.tugas.show', [$kelas, $tugas]) }}" class="inline-flex items-center rounded bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Nilai Pengumpulan</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" style="display: none;" class="p-6 bg-white rounded-b-md border-t border-pink-200 shadow-inner">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-4 border-b pb-2">Edit Tugas</h4>
                                            <form method="POST" action="{{ route('mentor.kelas.tugas.update', [$kelas, $tugas]) }}" class="grid gap-4">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Judul Tugas</label>
                                                        <input type="text" name="judul" value="{{ $tugas->judul }}" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                                                        <select name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                            <option value="draft" {{ $tugas->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                            <option value="aktif" {{ $tugas->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                            <option value="selesai" {{ $tugas->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Tugas</label>
                                                    <textarea name="deskripsi" rows="3" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>{{ $tugas->deskripsi }}</textarea>
                                                </div>

                                                <div class="grid sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Tenggat Waktu / Deadline</label>
                                                        <input type="datetime-local" name="deadline" value="{{ date('Y-m-d\TH:i', strtotime($tugas->deadline)) }}" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-slate-700 mb-1">Nilai Maksimal</label>
                                                        <input type="number" name="nilai_maksimal" min="1" max="100" value="{{ $tugas->nilai_maksimal }}" class="w-full rounded border border-slate-300 px-3 py-2 text-black text-sm focus:border-sky-500 focus:ring-sky-500" required>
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
            </div>
        </div>
    </div>
</x-layouts.app>

