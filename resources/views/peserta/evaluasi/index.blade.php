<x-layouts.app>
	<div class="min-h-screen bg-slate-50">
		<div class="bg-[#0b2158] px-4 py-8 text-white sm:px-6 sm:py-10 lg:px-12">
			<div class="mx-auto max-w-7xl space-y-4">
				<div class="flex items-center gap-2 text-sm text-white/75">
					<a href="{{ $isSingleView ? route('peserta.kelas.evaluasi.index', ['kelas' => $kelas]) : route('peserta.kelas.show', ['kelas' => $kelas]) }}" class="inline-flex items-center gap-2 font-medium hover:underline">
						<span aria-hidden="true">&larr;</span>
						<span>{{ $isSingleView ? 'Kembali ke Daftar Evaluasi' : 'Menu Utama Kelas' }}</span>
					</a>
					<span class="text-white/40">&rsaquo;</span>
					<span>Evaluasi</span>
				</div>
				<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
					<div class="max-w-3xl space-y-3">
						<p class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white/85">Ruang Evaluasi</p>
						<h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $kelas->nama }}</h1>
						<p class="text-sm leading-6 text-white/75 sm:text-base">Gunakan halaman ini untuk membuka dan mengirim evaluasi kelas.</p>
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
			$submissionStatus = $flowState['evaluation_submitted'] ?? false;
			$accessStatus = $flowState['evaluation_open'] ?? false;
			@endphp

			<div class="border border-slate-200 bg-white p-6 shadow-sm">
				<div class="mb-8 flex flex-wrap items-start justify-between gap-4">
					<div>
						<h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">Evaluasi Kelas</h2>
					</div>
					<span class="rounded-full px-3 py-1 text-xs font-semibold {{ $submissionStatus ? 'bg-emerald-100 text-emerald-800' : ($accessStatus ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">
						{{ $submissionStatus ? 'Terkirim' : ($accessStatus ? 'Terbuka' : 'Terkunci') }}
					</span>
				</div>

				<div class="mb-6 space-y-1 border-b border-slate-200 pb-6 text-sm text-slate-600">
					<p><span class="font-semibold text-slate-900">Kelas:</span> {{ $kelas->nama }}</p>
					<p><span class="font-semibold text-slate-900">Status akses:</span> {{ $accessStatus ? 'Terbuka' : 'Terkunci' }}</p>
				</div>

				<div class="space-y-4 text-sm text-slate-800">
					<p>Evaluasi ini disiapkan sebagai link eksternal seperti GForm atau instrumen lain yang diberikan mentor. Setelah dikirim, penugasan akan terbuka.</p>

					@if ($evaluations->isEmpty())
						<div class="rounded border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700">Belum ada evaluasi yang dipublikasikan.</div>
					@else
						<div class="space-y-3">
							@foreach ($evaluations as $evaluation)
								<div class="rounded border border-slate-200 bg-slate-50 px-4 py-3">
									<div class="flex flex-wrap items-center gap-2">
										@if ($isSingleView)
											<h3 class="font-semibold text-slate-900">{{ preg_replace('/^Evaluasi:\s*/i', '', $evaluation->judul) }}</h3>
										@else
											<a href="{{ route('peserta.kelas.evaluasi.index', ['kelas' => $kelas, 'materi' => $evaluation]) }}" class="font-semibold text-slate-900 hover:underline">{{ preg_replace('/^Evaluasi:\s*/i', '', $evaluation->judul) }}</a>
										@endif
										@if ($evaluation->url)
											<a href="{{ $evaluation->url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-amber-700 hover:underline">Buka link</a>
										@endif
									</div>
									@if ($evaluation->isi)
										<p class="mt-1 text-slate-700">{{ $evaluation->isi }}</p>
									@endif
									<p class="mt-1 text-[11px] text-slate-500">Dibuat: {{ $evaluation->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
								</div>
							@endforeach
						</div>
					@endif
				</div>

				<hr class="border-slate-200 my-5">

				<div class="mt-8 flex flex-wrap gap-2">
						<a href="{{ $isSingleView ? route('peserta.kelas.evaluasi.index', ['kelas' => $kelas]) : route('peserta.kelas.show', ['kelas' => $kelas]) }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">{{ $isSingleView ? 'Kembali ke Daftar Evaluasi' : 'Menu Utama Kelas' }}</a>
					@if (! $submissionStatus && $accessStatus)
						<form method="POST" action="{{ route('peserta.kelas.evaluasi.submit', $kelas) }}">
							@csrf
							<button type="submit" class="inline-flex items-center rounded-full bg-amber-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-700">Kirim evaluasi</button>
						</form>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-layouts.app>
