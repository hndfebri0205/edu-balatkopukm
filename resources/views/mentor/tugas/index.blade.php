<x-layouts.app>
	<div class="min-h-screen bg-[#F0F5FF] py-8 sm:py-10">
		<div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
			<!-- Header Card Claymorphic Blue -->
			<div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[4px_4px_0px_0px_#0f172a]">
				<div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
					<div>
						<div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
							<flux:icon name="clipboard-document-check" class="size-3.5" />
							<span>Mentor · Penilaian Tugas</span>
						</div>
						<h1 class="mt-2 text-2xl sm:text-3xl font-black text-slate-900">{{ $tugas->judul }}</h1>
						<div class="mt-2 flex flex-wrap items-center gap-3 text-xs font-bold text-slate-600">
							<span class="rounded-full border border-slate-900 bg-sky-100 px-2.5 py-0.5 text-blue-900">Kelas: {{ $kelas->nama }}</span>
							<span class="rounded-full border border-slate-900 bg-amber-100 px-2.5 py-0.5 text-amber-900">Nilai Maks: {{ $tugas->nilai_maksimal }} Poin</span>
							<x-creator-badge :creator="$tugas->creator" />
						</div>
					</div>

					<div class="shrink-0">
						<a href="{{ route('mentor.kelas.show', $kelas) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-100 hover:bg-slate-200 px-5 py-3 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
							<flux:icon name="arrow-left" class="size-3.5" />
							<span>Kembali ke Kelas</span>
						</a>
					</div>
				</div>
			</div>

			@if (trim((string) $tugas->deskripsi) !== '' || $tugas->file_soal || count($tugas->mediaLinks()) > 0)
				<section class="overflow-hidden rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a]">
					<div class="p-6 space-y-2">
						<h2 class="text-xs font-black uppercase tracking-wider text-slate-700">Instruksi &amp; Lampiran Soal Tugas</h2>
						@if (trim((string) $tugas->deskripsi) !== '')
							<div class="text-xs sm:text-sm font-medium leading-relaxed text-slate-800">
								{!! $tugas->formattedDeskripsiHtml() !!}
							</div>
						@endif
					</div>
					<x-tugas-media-preview :tugas="$tugas" :embedded="true" />
				</section>
			@endif

			@if (session('status'))
				<div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
					{{ session('status') }}
				</div>
			@endif

			@if ($errors->any())
				<div class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
					<p class="font-black uppercase tracking-wider">Periksa kembali data penilaian berikut:</p>
					<ul class="mt-2 list-disc space-y-1 pl-5">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			@if ($tugas->submissions->isEmpty())
				<div class="rounded-3xl border-2 border-slate-900 bg-white p-12 text-center shadow-[4px_4px_0px_0px_#0f172a]">
					<div class="mx-auto flex size-14 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-200 shadow-[2px_2px_0px_0px_#0f172a]">
						<flux:icon name="document" class="size-7 text-slate-900" />
					</div>
					<h3 class="mt-4 text-base font-black text-slate-900">Belum Ada Pengumpulan Tugas</h3>
					<p class="mt-1 text-xs font-bold text-slate-600">Peserta di kelas ini belum mengunggah jawaban untuk tugas ini.</p>
				</div>
			@else
				<div class="space-y-6">
					<div class="flex items-center justify-between">
						<span class="text-xs font-black uppercase tracking-wider text-slate-500">Daftar Pengumpulan Peserta ({{ $tugas->submissions->count() }})</span>
					</div>

					@foreach ($tugas->submissions as $submission)
						<section class="overflow-hidden rounded-3xl border-2 border-slate-900 bg-white shadow-[4px_4px_0px_0px_#0f172a]">
							<div class="grid gap-0 lg:grid-cols-[1.15fr_0.85fr]">
								<!-- Left Column: Jawaban Peserta -->
								<div class="border-b-2 border-slate-900 p-6 lg:border-b-0 lg:border-r-2">
									<div class="flex flex-col gap-4">
										<div class="flex items-center gap-3">
											<span class="flex size-11 shrink-0 items-center justify-center rounded-2xl border-2 border-slate-900 bg-sky-300 text-sm font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a]">
												{{ substr($submission->peserta->name ?? 'P', 0, 1) }}
											</span>
											<div>
												<h2 class="text-xl font-black text-slate-900">{{ $submission->peserta->name }}</h2>
												<p class="text-xs font-bold text-slate-500">Dikumpulkan: {{ $submission->submitted_at?->format('d M Y, H:i') ?? '-' }}</p>
											</div>
										</div>

										<div class="space-y-3 pt-2">
											@if ($submission->komentar)
												<div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
													<p class="text-xs font-black uppercase tracking-wider text-slate-700">Teks / Link Jawaban:</p>
													<p class="mt-1.5 whitespace-pre-line text-xs sm:text-sm font-medium text-slate-800">{{ $submission->komentar }}</p>
												</div>
											@endif

											@if ($submission->file)
												@php
													$fileUrl = asset('storage/' . $submission->file);
													$extension = strtolower(pathinfo($submission->file, PATHINFO_EXTENSION));
												@endphp
												<div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
													<p class="text-xs font-black uppercase tracking-wider text-slate-700">File Unggahan Tugas:</p>
													<div class="mt-3 overflow-hidden rounded-xl border-2 border-slate-900 bg-white">
														@if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
															<img src="{{ $fileUrl }}" alt="File tugas {{ $submission->peserta->name }}" class="max-h-96 w-full object-contain">
														@elseif ($extension === 'pdf')
															<iframe src="{{ $fileUrl }}" class="h-96 w-full border-0" title="File tugas {{ $submission->peserta->name }}"></iframe>
														@else
															<div class="flex flex-col items-center justify-center gap-3 p-6 text-center text-slate-600">
																<flux:icon name="document" class="size-8 text-slate-400" />
																<p class="text-xs font-bold">Format file tidak mendukung pratinjau langsung.</p>
																<a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-blue-600 px-4 py-2 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a]">
																	<flux:icon name="arrow-top-right-on-square" class="size-3.5" />
																	<span>Buka File Dokumen</span>
																</a>
															</div>
														@endif
													</div>
													<div class="mt-3">
														<a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-black text-blue-700 hover:underline">
															<flux:icon name="arrow-down-tray" class="size-3.5" />
															<span>Unduh / Buka file asli</span>
														</a>
													</div>
												</div>
											@endif
										</div>
									</div>
								</div>

								<!-- Right Column: Form Penilaian Mentor -->
								<div class="bg-blue-50/30 p-6 flex flex-col justify-between">
									<div>
										<div class="flex items-center justify-between gap-3 border-b-2 border-slate-900/10 pb-4">
											<div>
												<p class="text-xs font-black uppercase tracking-wider text-slate-700">Form Penilaian</p>
												<p class="text-[11px] font-bold text-slate-500">Pilih skor cepat atau ketik manual.</p>
											</div>

											@if ($submission->nilai_mentor !== null)
												<span class="rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
													Nilai: {{ $submission->nilai_mentor }}
												</span>
											@endif
										</div>

										<form method="POST" action="{{ route('mentor.kelas.tugas.submissions.grade', [$kelas, $tugas, $submission]) }}" class="mt-4 space-y-4">
											@csrf
											@method('PUT')

											<div>
												<span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Nilai Tugas (0 - {{ $tugas->nilai_maksimal }})</span>
												<div class="flex flex-wrap gap-1.5">
													@foreach ([100, 90, 80, 70, 60, 50] as $score)
														<button type="button" data-score-value="{{ $score }}" class="score-chip inline-flex items-center justify-center rounded-xl border-2 border-slate-900 bg-white px-3 py-1 text-xs font-black text-slate-800 shadow-[1.5px_1.5px_0px_0px_#0f172a] hover:bg-sky-200 transition-all">
															{{ $score }}
														</button>
													@endforeach
												</div>
												<input type="number" name="nilai_mentor" min="0" max="{{ $tugas->nilai_maksimal }}" value="{{ old('nilai_mentor', $submission->nilai_mentor) }}" class="mt-3 block w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden" required>
											</div>

											<div>
												<span class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">Catatan / Umpan Balik Mentor</span>
												<textarea name="catatan_mentor" rows="4" class="block w-full rounded-2xl border-2 border-slate-900 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:outline-hidden" placeholder="Berikan komentar perbaikan atau apresiasi...">{{ old('catatan_mentor', $submission->catatan_mentor) }}</textarea>
											</div>

											<div class="pt-2">
												<button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-emerald-400 hover:bg-emerald-300 py-3 text-xs font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
													<flux:icon name="check" class="size-4" />
													<span>Simpan & Beri Nilai</span>
												</button>
											</div>
										</form>
									</div>
								</div>
							</div>
						</section>
					@endforeach
				</div>
			@endif
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			document.querySelectorAll('[data-score-value]').forEach((button) => {
				button.addEventListener('click', () => {
					const card = button.closest('section');
					if (!card) {
						return;
					}

					const input = card.querySelector('input[name="nilai_mentor"]');
					if (!input) {
						return;
					}

					input.value = button.dataset.scoreValue || '';
					input.focus();
				});
			});
		});
	</script>
</x-layouts.app>
