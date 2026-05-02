<x-layouts.app>
	<div class="min-h-screen bg-slate-50">
		<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">

			<div class="mb-4">
				<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center text-sm font-medium text-sky-600 hover:underline">
					&larr; <span class="ml-1">Kembali ke {{ $kelas->nama }}</span>
				</a>
			</div>

			
			<!-- Content Area -->
			<div class="border border-slate-200 bg-white p-6 shadow-sm">
				<!-- Header -->
				<div class="mb-8">
					<h1 class="text-3xl font-semibold tracking-tight text-slate-900">{{ $tugas->judul }}</h1>
				</div>

				<!-- Meta Details -->
				<div class="mb-6 space-y-1 border-b border-slate-200 pb-6 text-sm text-slate-600">
					<p><span class="font-semibold text-slate-900">Opened:</span> {{ $tugas->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
					<p><span class="font-semibold text-slate-900">Due:</span> {{ $tugas->deadline?->format('l, d F Y, h:i A') ?? '-' }}</p>
				</div>

				<!-- Description -->
				<div class="mb-10 whitespace-pre-wrap leading-relaxed text-sm text-slate-800">{{ $tugas->deskripsi ?: 'Tidak ada deskripsi.' }}</div>

				<hr class="mb-8 border-slate-200" />

				<!-- Action Button OR Form -->
				@if (session('status'))
					<div class="mb-4 border border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm text-emerald-800">
						{{ session('status') }}
					</div>
				@endif
				@if ($errors->any())
					<div class="mb-4 border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
						<ul class="list-disc pl-5">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				@if (! request()->routeIs('*.submit.view*') && ! request()->has('action'))
					<!-- Submission Status Table -->
					<h2 class="mb-4 text-2xl font-semibold text-slate-800">Submission status</h2>

					<div class="mb-6 overflow-x-auto border border-slate-200">
						<table class="w-full text-left text-sm">
							<tbody>
								<tr class="border-b border-slate-200">
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">Submission status</th>
									<td class="px-4 py-3 {{ $submission ? 'bg-emerald-100 text-emerald-900' : 'text-slate-700' }}">
										{{ $submission ? 'Submitted for grading' : 'No attempt' }}
									</td>
								</tr>
								<tr class="border-b border-slate-200">
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">Grading status</th>
									<td class="px-4 py-3 text-slate-700">
										@if ($submission && $submission->nilai_mentor !== null)
											Graded ({{ $submission->nilai_mentor }})
										@else
											Not graded
										@endif
									</td>
								</tr>
								<!-- Time remaining -->
								@php
									$now = now();
									$deadline = $tugas->deadline;
									$timeRemainingText = '';
									if (! $deadline) {
									    $timeRemainingText = '-';
									} elseif ($submission && $submission->submitted_at) {
									    if ($submission->submitted_at->lt($deadline)) {
									        $diff = $submission->submitted_at->diffForHumans($deadline, true);
									        $timeRemainingText = "Assignment was submitted $diff early";
									    } else {
									        $diff = $submission->submitted_at->diffForHumans($deadline, true);
									        $timeRemainingText = "Assignment was submitted $diff late";
									    }
									} else {
									    if ($now->lt($deadline)) {
									        $timeRemainingText = $now->diffForHumans($deadline, true);
									    } else {
									        $timeRemainingText = 'Assignment is overdue by ' . $now->diffForHumans($deadline, true);
									    }
									}
								@endphp
								<tr class="border-b border-slate-200">
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">Time remaining</th>
									<td class="px-4 py-3 {{ $submission && $submission->submitted_at && $submission->submitted_at->lt($deadline) ? 'bg-emerald-100 text-emerald-900' : ($now->gt($deadline) && ! $submission ? 'bg-rose-100 text-rose-900' : 'text-slate-700') }}">
										{{ $timeRemainingText }}
									</td>
								</tr>
								<tr class="border-b border-slate-200">
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">Last modified</th>
									<td class="px-4 py-3 text-slate-700">
										{{ $submission ? $submission->submitted_at->format('l, d F Y, h:i A') : '-' }}
									</td>
								</tr>
								<tr class="border-b border-slate-200">
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">File submissions</th>
									<td class="px-4 py-3 text-slate-700">
										@if ($submission && $submission->file)
											<a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="flex items-center gap-2 text-sky-700 hover:underline">
												<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
												</svg>
												<span>{{ basename($submission->file) }}</span>
											</a>
										@else
											-
										@endif
										@if ($submission && $submission->komentar)
											<div class="mt-2 whitespace-pre-wrap text-sm text-slate-600">{{ $submission->komentar }}</div>
										@endif
									</td>
								</tr>
								<tr>
									<th class="w-1/3 border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-800">Submission comments</th>
									<td class="px-4 py-3 text-slate-700">
										@if ($submission && $submission->catatan_mentor)
											<p class="whitespace-pre-wrap">{{ $submission->catatan_mentor }}</p>
										@else
											<div class="flex items-center gap-1 opacity-70">
												<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
												Comments (0)
											</div>
										@endif
									</td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="mt-6 flex justify-center gap-2 text-center">
						<form action="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" method="GET">
							<input type="hidden" name="action" value="edit">
							<button type="submit" class="rounded bg-blue-600 px-5 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700">
								{{ $submission ? 'Edit submission' : 'Add submission' }}
							</button>
						</form>
					</div>
				@else
					<!-- Submission Form Area -->
					<div class="flex cursor-pointer items-center justify-between border border-slate-200 bg-slate-50 p-3 text-sm font-semibold text-slate-700">
						<div class="flex items-center gap-2">
							<svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
							File submissions
						</div>
					</div>
					<form method="POST" action="{{ route('peserta.kelas.tugas.submit', [$kelas, $tugas]) }}" enctype="multipart/form-data" class="mt-4 border border-slate-200">
						@csrf

						<div class="p-6">
							<div class="flex flex-col gap-6 lg:flex-row">
								<div class="w-full lg:w-1/4">
									<label class="block text-sm font-medium text-slate-700">File submissions</label>
								</div>
								<div class="w-full space-y-4 lg:w-3/4">
									<div class="mb-1 text-right text-[11px] text-slate-500">Maximum file size: 8 MB, maximum number of files: 1</div>

									<div class="rounded border border-slate-300 bg-white">
										<!-- File manager toolbar simulation -->
										<div class="flex items-center gap-1 border-b border-slate-200 bg-slate-50 p-2">
											<div class="flex rounded bg-blue-600 p-1 text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg></div>
											<div class="flex rounded bg-blue-600 p-1 text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg></div>
											<div class="flex rounded bg-blue-600 p-1 text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg></div>
										</div>
										<div class="relative m-2 rounded border-2 border-dashed border-slate-200 bg-slate-50 p-8 text-center text-slate-500 transition-colors hover:bg-slate-100">
											<svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
												<path d="M28 8H12a4 4 0 00-4 4v20m0 0v4a4 4 0 004 4h20a4 4 0 004-4V28m-4-4h4V12a4 4 0 00-4-4h-4m-4 8v16m0 0l-4-4m4 4l4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
											<div class="mt-4 flex justify-center text-sm">
												<label for="file-upload" class="relative cursor-pointer rounded-md border border-slate-300 bg-white px-3 py-1 font-medium text-blue-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-500 focus-within:ring-offset-2 hover:text-blue-500">
													<span>Select a file</span>
													<input id="file-upload" name="file" type="file" class="sr-only" required>
												</label>
												<p class="flex items-center pl-2">or drag and drop</p>
											</div>
											<div id="file-name-display" class="mt-2 h-5 text-sm font-medium text-slate-800"></div>
										</div>
									</div>

									<div>
										<label class="mb-1 block text-sm font-medium text-slate-700">Teks / Link tambahan (Opsional)</label>
										<textarea name="komentar" rows="3" class="block w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Tulis jawaban teks, link Google Drive, atau catatan tambahan">{{ old('komentar', $submission?->komentar) }}</textarea>
									</div>
								</div>
							</div>
						</div>

						<div class="flex justify-center gap-2 border-t border-slate-200 bg-white px-6 py-4">
							<button type="submit" class="rounded bg-red-600 px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">Save changes</button>
							<a href="{{ route('peserta.kelas.tugas.show', [$kelas, $tugas]) }}" class="rounded bg-red-500 px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-red-600">Cancel</a>
						</div>
					</form>

					<script>
					 document.getElementById('file-upload').addEventListener('change', function(e) {
					  const fileName = e.target.files[0]?.name;
					  if (fileName) {
					   document.getElementById('file-name-display').textContent = 'Selected: ' + fileName;
					  } else {
					   document.getElementById('file-name-display').textContent = '';
					  }
					 });
					</script>
				@endif
			</div>

			<section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
				<div class="mb-6">
					<h2 class="text-xl font-semibold text-slate-900">Kumpulkan Tugas</h2>
					<p class="mt-1 text-sm text-slate-500">Isi salah satu: unggah file, atau tulis jawaban/link pada kolom teks di bawah.</p>
				</div>

				<form method="POST" action="{{ route('peserta.kelas.tugas.submit', [$kelas, $tugas]) }}" enctype="multipart/form-data" class="grid gap-5">
					@csrf

					<label class="block">
						<span class="text-sm font-medium text-slate-700">File Tugas</span>
						<input type="file" name="file" class="mt-1 block w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
						<span class="mt-1 block text-xs text-slate-500">Format yang diterima: pdf, doc, docx, zip, rar, png, jpg, jpeg.</span>
					</label>

					<label class="block">
						<span class="text-sm font-medium text-slate-700">Teks / Link</span>
						<textarea name="komentar" rows="7" class="mt-1 block w-full rounded-none border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none" placeholder="Tulis jawaban, link Google Drive, link video, atau catatan pendukung lainnya">{{ old('komentar', $submission?->komentar) }}</textarea>
					</label>

					<div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
						<p class="text-xs text-slate-500">Jika mengirim ulang, data pengumpulan sebelumnya akan diganti.</p>
						<button type="submit" class="inline-flex items-center justify-center rounded-none bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Kirim Tugas</button>
					</div>
				</form>
			</section>
		</div>
	</div>
</x-layouts.app>
