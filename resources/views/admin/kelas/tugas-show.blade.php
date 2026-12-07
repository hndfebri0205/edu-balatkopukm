<x-layouts.app>
	<div class="min-h-screen bg-slate-50">
		<div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
			<section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
				<p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Penilaian Tugas (Admin)</p>
				<div class="mt-2 flex flex-col gap-2 lg:flex-row lg:items-end lg:justify-between">
					<div>
						<h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $tugas->judul }}</h1>
						<p class="mt-2 text-sm text-slate-600">Kelas: {{ $kelas->nama }}</p>
						<p class="mt-1 text-sm text-slate-600">Nilai maksimal: {{ $tugas->nilai_maksimal }}</p>
						<div class="mt-2 flex flex-wrap items-center gap-2">
							<x-creator-badge :creator="$tugas->creator" />
						</div>
					</div>

					<a href="{{ route('admin.kelas.show', $kelas) }}" class="inline-flex items-center justify-center rounded-none border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali ke Kelas</a>
				</div>
			</section>

			@if (trim((string) $tugas->deskripsi) !== '' || $tugas->file_soal || count($tugas->mediaLinks()) > 0)
				<section class="overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
					<div class="p-6 space-y-2">
						<h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Instruksi &amp; Lampiran Soal Tugas</h2>
						@if (trim((string) $tugas->deskripsi) !== '')
							<div class="text-sm leading-relaxed text-slate-800">
								{!! $tugas->formattedDeskripsiHtml() !!}
							</div>
						@endif
					</div>
					<x-tugas-media-preview :tugas="$tugas" :embedded="true" />
				</section>
			@endif

			@if (session('status'))
				<div class="rounded-none border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
			@endif

			@if ($errors->any())
				<div class="rounded-none border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
					<p class="font-semibold">Periksa kembali form berikut:</p>
					<ul class="mt-2 list-disc space-y-1 pl-5">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			@if ($tugas->submissions->isEmpty())
				<section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-500">
					Belum ada peserta yang mengumpulkan tugas ini.
				</section>
			@else
				<div class="space-y-6">
					<div class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Nilai Pengumpulan</div>

					@foreach ($tugas->submissions as $submission)
						<section class="overflow-hidden rounded-none border border-slate-200 bg-white shadow-sm">
							<div class="grid gap-0 lg:grid-cols-[1.15fr_0.85fr]">
								<div class="border-b border-slate-200 p-6 lg:border-b-0 lg:border-r">
									<div class="flex flex-col gap-4">
										<div>
											<p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Peserta</p>
											<h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $submission->peserta->name }}</h2>
											<p class="mt-1 text-sm text-slate-500">Dikumpulkan {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}</p>
										</div>

										<div class="space-y-3 text-sm text-slate-600">
											@if ($submission->komentar)
												<div class="rounded-none border border-slate-200 bg-slate-50 p-4">
													<p class="font-semibold text-slate-900">Teks / Link</p>
													<p class="mt-2 whitespace-pre-line text-slate-700">{{ $submission->komentar }}</p>
												</div>
											@endif

											@if ($submission->file)
												@php
													$fileUrl = asset('storage/' . $submission->file);
													$extension = strtolower(pathinfo($submission->file, PATHINFO_EXTENSION));
												@endphp
												<div class="rounded-none border border-slate-200 bg-slate-50 p-4">
													<p class="font-semibold text-slate-900">File Unggahan</p>
													<div class="mt-3 overflow-hidden rounded border border-slate-200 bg-white">
														@if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
															<img src="{{ $fileUrl }}" alt="File tugas {{ $submission->peserta->name }}" class="max-h-96 w-full object-contain">
														@elseif ($extension === 'pdf')
															<iframe src="{{ $fileUrl }}" class="h-120 w-full border-0" title="File tugas {{ $submission->peserta->name }}"></iframe>
														@else
															<div class="flex flex-col items-center justify-center gap-3 p-6 text-center text-slate-500">
																<p>Pratinjau tidak tersedia untuk format ini.</p>
																<a href="{{ $fileUrl }}" target="_blank" class="inline-flex items-center justify-center rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Buka File</a>
															</div>
														@endif
													</div>
													<div class="mt-3">
														<a href="{{ $fileUrl }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">Unduh / buka file</a>
													</div>
												</div>
											@endif
										</div>
									</div>
								</div>

								<div class="p-6">
									<div class="flex items-center justify-between gap-3">
										<div>
											<p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Penilaian</p>
											<p class="mt-1 text-sm text-slate-600">Pilih nilai cepat atau isi manual pada field yang sama.</p>
										</div>

										@if ($submission->nilai_mentor !== null)
											<span class="rounded-none border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Sudah dinilai: {{ $submission->nilai_mentor }}</span>
										@endif
									</div>

									<form method="POST" action="{{ route('admin.kelas.tugas.submissions.grade', [$kelas, $tugas, $submission]) }}" class="mt-5 grid gap-4">
										@csrf
										@method('PUT')

										<label class="block">
											<span class="text-sm font-medium text-slate-700">Nilai</span>
											<div class="mt-2 flex flex-wrap gap-2">
												@foreach ([100, 90, 80, 70, 60, 50] as $score)
													<button type="button" data-score-value="{{ $score }}" class="score-chip inline-flex items-center justify-center rounded-none border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-slate-400 hover:bg-slate-100">{{ $score }}</button>
												@endforeach
											</div>
											<input type="number" name="nilai_mentor" min="0" max="{{ $tugas->nilai_maksimal }}" value="{{ old('nilai_mentor', $submission->nilai_mentor) }}" class="mt-3 block w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none" required>
											<p class="mt-1 text-xs text-slate-500">Klik nilai cepat atau ketik manual pada kolom yang sama.</p>
										</label>

										<label class="block">
											<span class="text-sm font-medium text-slate-700">Catatan Penilaian</span>
											<textarea name="catatan_mentor" rows="4" class="mt-1 block w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none" placeholder="Tambahkan komentar jika perlu">{{ old('catatan_mentor', $submission->catatan_mentor) }}</textarea>
										</label>

										<div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
											<p class="text-xs text-slate-500">Penilaian terakhir akan menggantikan nilai sebelumnya.</p>
											<button type="submit" class="inline-flex items-center justify-center rounded-none bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">Simpan Nilai</button>
										</div>
									</form>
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
