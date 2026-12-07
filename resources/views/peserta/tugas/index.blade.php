<x-layouts.app>
	<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
		<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

			<!-- Back navigation -->
			<div>
				<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-slate-50 hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
					<flux:icon name="arrow-left" class="size-3.5" />
					<span>Kembali ke {{ $kelas->nama }}</span>
				</a>
			</div>

			<!-- Main Container Card Claymorphic -->
			<div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a]">
				<!-- Header & Meta -->
				<div class="border-b-2 border-slate-900 pb-6">
					<div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-sky-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
						<flux:icon name="clipboard-document-list" class="size-3.5" />
						<span>Tugas Pembelajaran</span>
					</div>
					<h1 class="mt-3 text-2xl sm:text-3xl font-black text-slate-900">{{ $tugas->judul }}</h1>

					<div class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
						<span class="rounded-full border border-slate-900 bg-slate-100 px-3 py-1 text-slate-800">
							Dibuka: {{ $tugas->created_at?->format('d M Y, H:i') ?? '-' }}
						</span>
						<span class="rounded-full border border-slate-900 bg-rose-100 px-3 py-1 text-rose-800">
							Batas: {{ $tugas->deadline?->format('d M Y, H:i') ?? '-' }}
						</span>
					</div>
				</div>

				<!-- Description & Attachments Box -->
				<div class="my-6 overflow-hidden rounded-2xl border border-slate-300 bg-white">
					<div class="p-5 space-y-2">
						<h3 class="text-xs font-black uppercase tracking-wider text-slate-600">Instruksi Tugas:</h3>
						<div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-800">
							{!! $tugas->formattedDeskripsiHtml() ?: 'Tidak ada instruksi khusus dari pengajar.' !!}
						</div>
					</div>
					<x-tugas-media-preview :tugas="$tugas" :embedded="true" />
				</div>

				<!-- Alerts -->
				@if (session('status'))
					<div class="mb-6 rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 text-center font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
						{{ session('status') }}
					</div>
				@endif

				@if ($errors->any())
					<div class="mb-6 rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
						<ul class="list-disc pl-5 space-y-1">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				@if (! request()->routeIs('*.submit.view*') && ! request()->has('action'))
					<!-- Submission Status Table -->
					<div class="mb-4 flex items-center justify-between">
						<h2 class="text-lg font-black text-slate-900">Status Pengumpulan</h2>
					</div>

					<div class="overflow-hidden rounded-2xl border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a]">
						<table class="w-full text-left text-xs sm:text-sm">
							<tbody class="divide-y-2 divide-slate-900">
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">Status Tugas</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold {{ $submission ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">
										@if ($submission)
											<span class="inline-flex items-center gap-1.5 rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-xs font-black text-slate-950">
												Sudah Dikumpulkan
											</span>
										@else
											<span class="inline-flex items-center gap-1.5 rounded-full border border-slate-900 bg-amber-200 px-2.5 py-0.5 text-xs font-black text-slate-950">
												Belum Dikumpulkan
											</span>
										@endif
									</td>
								</tr>
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">Status Penilaian</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold text-slate-800">
										@if ($submission && $submission->nilai_mentor !== null)
											<span class="inline-flex items-center gap-1.5 rounded-full border border-slate-900 bg-sky-200 px-2.5 py-0.5 text-xs font-black text-slate-950">
												Telah Dinilai: {{ $submission->nilai_mentor }} / {{ $tugas->nilai_maksimal }} Poin
											</span>
										@else
											<span class="text-xs text-slate-500">Belum dinilai oleh mentor</span>
										@endif
									</td>
								</tr>
								@php
									$now = now();
									$deadline = $tugas->deadline;
									$timeRemainingText = '';
									if (! $deadline) {
									    $timeRemainingText = '-';
									} elseif ($submission && $submission->submitted_at) {
									    if ($submission->submitted_at->lt($deadline)) {
									        $diff = $submission->submitted_at->diffForHumans($deadline, true);
									        $timeRemainingText = "Tugas dikumpulkan $diff lebih awal";
									    } else {
									        $diff = $submission->submitted_at->diffForHumans($deadline, true);
									        $timeRemainingText = "Tugas dikumpulkan $diff terlambat";
									    }
									} else {
									    if ($now->lt($deadline)) {
									        $timeRemainingText = $now->diffForHumans($deadline, true) . ' lagi';
									    } else {
									        $timeRemainingText = 'Telah melewati batas waktu ' . $now->diffForHumans($deadline, true);
									    }
									}
								@endphp
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">Sisa Waktu</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold {{ $now->gt($deadline) && ! $submission ? 'text-rose-600' : 'text-slate-800' }}">
										{{ $timeRemainingText }}
									</td>
								</tr>
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">Waktu Pengumpulan</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold text-slate-800">
										{{ $submission ? $submission->submitted_at->isoFormat('dddd, DD MMMM YYYY, HH:mm') : '-' }}
									</td>
								</tr>
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">File Unggahan</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold text-slate-800">
										@if ($submission && $submission->file)
											<a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-sky-200 px-3 py-1 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] hover:bg-sky-300">
												<flux:icon name="arrow-down-tray" class="size-3.5" />
												<span>{{ basename($submission->file) }}</span>
											</a>
										@else
											<span class="text-slate-400">-</span>
										@endif
										@if ($submission && $submission->komentar)
											<div class="mt-2 text-xs font-medium text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
												{{ $submission->komentar }}
											</div>
										@endif
									</td>
								</tr>
								<tr>
									<th class="w-1/3 border-r-2 border-slate-900 bg-blue-50/60 px-4 sm:px-6 py-3.5 font-black text-slate-900">Catatan Mentor</th>
									<td class="px-4 sm:px-6 py-3.5 font-bold text-slate-800">
										@if ($submission && $submission->catatan_mentor)
											<div class="rounded-xl border border-slate-200 bg-amber-50 p-3 text-xs font-bold text-amber-950">
												{{ $submission->catatan_mentor }}
											</div>
										@else
											<span class="text-xs text-slate-400">Belum ada catatan umpan balik</span>
										@endif
									</td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="mt-6 flex justify-center">
						<form action="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" method="GET">
							<input type="hidden" name="action" value="edit">
							<button type="submit" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-3 text-xs font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
								<flux:icon name="arrow-up-tray" class="size-4" />
								<span>{{ $submission ? 'Ubah Pengumpulan Tugas' : 'Kirim Tugas Sekarang' }}</span>
							</button>
						</form>
					</div>
				@else
					<!-- Form Pengumpulan Tugas -->
					<div class="rounded-2xl border-2 border-slate-900 bg-sky-100 p-4 text-xs font-black uppercase text-blue-950 shadow-[2px_2px_0px_0px_#0f172a]">
						Formulir Pengunggahan Jawaban Tugas
					</div>

					<form method="POST" action="{{ route('peserta.kelas.tugas.submit', [$kelas, $tugas]) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
						@csrf

						<div>
							<span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Unggah File Tugas (PDF / Gambar / ZIP)</span>
							<p class="text-[11px] font-bold text-slate-500 mb-2">Ukuran file maksimal: 8 MB. Jumlah file: 1 dokumen.</p>

							<div class="rounded-3xl border-2 border-dashed border-slate-900 bg-slate-50 p-8 text-center shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50 transition-colors">
								<flux:icon name="arrow-up-tray" class="mx-auto size-10 text-blue-600" />
								<div class="mt-4 flex justify-center text-xs">
									<label for="file-upload" class="cursor-pointer rounded-xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-2 font-black text-white shadow-[2px_2px_0px_0px_#0f172a]">
										<span>Pilih File dari Perangkat</span>
										<input id="file-upload" name="file" type="file" class="sr-only" required>
									</label>
								</div>
								<div id="file-name-display" class="mt-3 text-xs font-black text-blue-900"></div>
							</div>
						</div>

						<div>
							<span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Teks / Tautan Tambahan (Opsional)</span>
							<textarea name="komentar" rows="3" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" placeholder="Tuliskan tautan Google Drive / Figma / catatan tambahan jika diperlukan...">{{ old('komentar', $submission?->komentar) }}</textarea>
						</div>

						<div class="flex justify-center gap-3 pt-4 border-t-2 border-slate-900/10">
							<button type="submit" class="rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 px-6 py-3 text-xs font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
								Simpan & Kirim Tugas
							</button>
							<a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-5 py-3 text-xs font-black text-slate-800 shadow-[3px_3px_0px_0px_#0f172a]">
								Batal
							</a>
						</div>
					</form>

					<script>
						document.getElementById('file-upload').addEventListener('change', function(e) {
							const fileName = e.target.files[0]?.name;
							if (fileName) {
								document.getElementById('file-name-display').textContent = 'File Terpilih: ' + fileName;
							} else {
								document.getElementById('file-name-display').textContent = '';
							}
						});
					</script>
				@endif
			</div>
		</div>
	</div>
</x-layouts.app>
