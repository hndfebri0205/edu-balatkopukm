<x-layouts.app>
	<div class="min-h-screen bg-slate-50">
		<div class="bg-[#0b2158] px-4 py-8 text-white sm:px-6 sm:py-10 lg:px-12">
			<div class="mx-auto max-w-7xl space-y-4">
				<div class="flex items-center gap-2 text-sm text-white/75">
					<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center gap-2 font-medium hover:underline">
						<span aria-hidden="true">&larr;</span>
						<span>Kembali ke {{ $kelas->nama }}</span>
					</a>
					<span class="text-white/40">&rsaquo;</span>
					<span>Quiz</span>
				</div>
				<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
					<div class="max-w-3xl space-y-3">
						<p class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white/85">Ruang Quiz</p>
						<h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $quiz->judul }}</h1>
						<p class="text-sm leading-6 text-white/75 sm:text-base">Halaman ini merangkum detail quiz dan menyediakan tautan untuk membukanya.</p>
					</div>
					<div class="flex flex-wrap gap-2">
						<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/15">Kembali ke kelas</a>
						<a href="{{ route('peserta.kelas.quiz.index', [$kelas, $quiz]) }}" class="inline-flex items-center rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#0b2158] transition hover:bg-slate-100">Akses Quiz</a>
					</div>	
				</div>
			</div>
		</div>

		<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-12">
			@if (session('status'))
				<div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
					{{ session('status') }}
				</div>
			@endif

			@if (session('error'))
				<div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
					{{ session('error') }}
				</div>
			@endif

			@if ($errors->any())
				<div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
					<ul class="list-disc space-y-1 pl-5">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			@php
				$ringkasan = $quiz->deskripsi ? strip_tags($quiz->deskripsi) : '';
				$tipeLabel = match ($quiz->tipe) {
					'pretest' => 'Pretest',
					'posttest' => 'Post Test',
					default => ucfirst($quiz->tipe ?? 'Quiz'),
				};
				$statusLabel = ucfirst($quiz->status);
				$statusClass = match ($quiz->status) {
					'aktif' => 'bg-emerald-100 text-emerald-800',
					'selesai' => 'bg-slate-200 text-slate-700',
					default => 'bg-amber-100 text-amber-800',
				};
			@endphp

			<div class="overflow-hidden border border-slate-200 bg-white shadow-sm">
				<div class="border-b border-slate-200 px-6 py-6 sm:px-8">
					<div class="flex flex-wrap items-start justify-between gap-4">
						<div class="max-w-3xl">
							<div class="flex flex-wrap items-center gap-2">
								<span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-700">Quiz</span>
								<span class="inline-flex items-center rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-700">{{ $tipeLabel }}</span>
								<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] {{ $statusClass }}">{{ $statusLabel }}</span>
							</div>
							<h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $quiz->judul }}</h2>
						</div>
						<div class="flex flex-wrap gap-2">
							<a href="{{ route('peserta.kelas.show', $kelas) }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">Kembali</a>
							<a href="{{ route('peserta.kelas.quiz.index', [$kelas, $quiz]) }}" class="inline-flex items-center rounded-full bg-[#0b2158] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#102b6f]">Akses Quiz</a>
						</div>
					</div>
				</div>

				<div class="grid gap-6 px-6 py-6 sm:px-8 lg:grid-cols-[minmax(0,1.3fr)_minmax(320px,0.7fr)]">
					<div>
						<div class="space-y-1 border-b border-slate-200 pb-6 text-sm text-slate-600">
							<p><span class="font-semibold text-slate-900">Tipe:</span> {{ $tipeLabel }}</p>
							<p><span class="font-semibold text-slate-900">Durasi pengerjaan:</span> {{ $quiz->waktu_pengerjaan }} menit</p>
							<p><span class="font-semibold text-slate-900">Nilai maksimal:</span> {{ $quiz->nilai_maksimal }}</p>
							<p><span class="font-semibold text-slate-900">Jumlah soal:</span> {{ $quiz->questions()->count() }}</p>
							<p><span class="font-semibold text-slate-900">Mulai:</span> {{ $quiz->mulai?->format('l, d F Y, h:i A') ?? '-' }}</p>
							<p><span class="font-semibold text-slate-900">Selesai:</span> {{ $quiz->selesai?->format('l, d F Y, h:i A') ?? '-' }}</p>
						</div>

						<div class="border-b border-slate-200 py-6 text-sm text-slate-800 p-6">
							<p class="mt-3 text-sm leading-6 text-blue-600 sm:text-base">{{ $ringkasan ?: 'Tidak ada deskripsi.' }}</p>
						</div>

						<div class="mt-6 rounded-none border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-700">
							<p class="font-semibold text-slate-900">Catatan quiz</p>
							<p class="mt-2 leading-6">Jika quiz sudah dibuka di kelas, gunakan tombol Akses Quiz untuk membuka halaman yang sama dari entry point ini.</p>
						</div>
					</div>

					<div class="space-y-4">
						<div class="rounded-none border border-slate-200 bg-slate-50 px-5 py-5">
							<h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Ringkasan</h3>
							<dl class="mt-4 space-y-3 text-sm text-slate-700">
								<div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-3">
									<dt class="font-medium text-slate-900">Random soal</dt>
									<dd class="text-right">{{ $quiz->random_soal ? 'Ya' : 'Tidak' }}</dd>
								</div>
								<div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-3">
									<dt class="font-medium text-slate-900">Auto grade</dt>
									<dd class="text-right">{{ $quiz->auto_grade ? 'Ya' : 'Tidak' }}</dd>
								</div>
								<div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-3">
									<dt class="font-medium text-slate-900">Status</dt>
									<dd class="text-right">{{ $statusLabel }}</dd>
								</div>
								<div class="flex items-start justify-between gap-4">
									<dt class="font-medium text-slate-900">Dibuat</dt>
									<dd class="text-right">{{ $quiz->created_at?->format('l, d F Y, h:i A') ?? '-' }}</dd>
								</div>
							</dl>
						</div>

						<div class="rounded-none border border-[#0b2158]/15 bg-white px-5 py-5 shadow-sm">
							<p class="text-sm font-semibold text-slate-900">Akses quiz</p>
							<p class="mt-2 text-sm leading-6 text-slate-600">Gunakan tautan ini untuk membuka quiz dari halaman detail.</p>
							<div class="mt-4 flex flex-wrap gap-2">
								<!-- <a href="{{ route('peserta.kelas.quiz.index', [$kelas, $quiz]) }}" class="inline-flex items-center rounded-full bg-[#0b2158] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#102b6f]">Akses Quiz</a> -->
								<form method="POST" action="{{ route('peserta.kelas.quiz.complete', [$kelas, $quiz]) }}">
									@csrf
									<button type="submit" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">Saya sudah mengerjakan</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-layouts.app>
