<x-layouts.app>
	<div class="min-h-screen bg-slate-50">
		<div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
			<div class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
				<p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Pengumpulan Tugas</p>
				<div class="mt-2 flex flex-col gap-2 lg:flex-row lg:items-end lg:justify-between">
					<div>
						<h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $tugas->judul }}</h1>
						<p class="mt-2 text-sm text-slate-600">Kelas: {{ $kelas->nama }}</p>
						<p class="mt-1 text-sm text-slate-600">Deadline: {{ $tugas->deadline?->format('d M Y H:i') ?? '-' }}</p>
					</div>

					<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center justify-center rounded-none border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">Kembali ke Kelas</a>
				</div>
			</div>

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

			<div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
				<section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
					<h2 class="text-lg font-semibold text-slate-900">Deskripsi Tugas</h2>
					<div class="mt-4 space-y-4 text-sm leading-7 text-slate-600">
						<p>{{ $tugas->deskripsi ?: 'Tidak ada deskripsi tambahan untuk tugas ini.' }}</p>

						<div class="rounded-none border border-slate-200 bg-slate-50 p-4 text-slate-700">
							<p class="font-semibold text-slate-900">Panduan pengumpulan</p>
							<p class="mt-2">Anda bisa mengirim file, atau mengetik jawaban dalam bentuk teks maupun link. Jika perlu, Anda juga boleh mengisi keduanya.</p>
						</div>
					</div>
				</section>

				<section class="rounded-none border border-slate-200 bg-white p-6 shadow-sm">
					<h2 class="text-lg font-semibold text-slate-900">Status Pengumpulan</h2>

					@if ($submission)
						<div class="mt-4 space-y-3 text-sm text-slate-600">
							<p><span class="font-semibold text-slate-900">Waktu kirim:</span> {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}</p>

							@if ($submission->nilai_mentor !== null)
								<p><span class="font-semibold text-slate-900">Nilai Mentor:</span> {{ $submission->nilai_mentor }}</p>
								@if ($submission->catatan_mentor)
									<div class="rounded-none border border-slate-200 bg-slate-50 p-4">
										<p class="font-semibold text-slate-900">Catatan Mentor</p>
										<p class="mt-2 whitespace-pre-line text-slate-700">{{ $submission->catatan_mentor }}</p>
									</div>
								@endif
							@endif

							@if ($submission->file)
								<p><span class="font-semibold text-slate-900">File:</span> <a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="text-sky-700 hover:underline">Lihat file</a></p>
							@endif

							@if ($submission->komentar)
								<div class="rounded-none border border-slate-200 bg-slate-50 p-4">
									<p class="font-semibold text-slate-900">Teks / Link</p>
									<p class="mt-2 whitespace-pre-line text-slate-700">{{ $submission->komentar }}</p>
								</div>
							@endif
						</div>
					@else
						<p class="mt-4 text-sm text-slate-600">Belum ada pengumpulan untuk tugas ini.</p>
					@endif
				</section>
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
