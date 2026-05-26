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
					<span>Diskusi</span>
				</div>
				<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
					<div class="max-w-3xl space-y-3">
						<p class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white/85">Ruang Diskusi</p>
						<h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $kelas->nama }}</h1>
						<p class="text-sm leading-6 text-white/75 sm:text-base">Membuka halaman ini langsung menandai topik yang tersedia sebagai sudah dibuka.</p>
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
			$topik = preg_replace('/^Diskusi:\s*/i', '', $diskusi->judul) ?: $diskusi->judul;
			$ringkasan = $diskusi->isi ? strip_tags($diskusi->isi) : '';
			@endphp

			<div class="border border-slate-200 bg-white p-6 shadow-sm">
				<div class="mb-8 flex flex-wrap items-start justify-between gap-4">
					<div>
						<h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $topik }}</h2>
					</div>
				</div>

				<div class="mb-6 space-y-1 border-b border-slate-200 pb-6 text-sm text-slate-600">
					<p><span class="font-semibold text-slate-900">Pertemuan:</span> {{ $diskusi->pertemuan ?? '-' }}</p>
					<p><span class="font-semibold text-slate-900">Dibuat:</span> {{ $diskusi->created_at?->format('l, d F Y, h:i A') ?? '-' }}</p>
				</div>

				<div class="whitespace-pre-wrap leading-relaxed text-sm text-slate-800">{{ $ringkasan ?: 'Tidak ada deskripsi.' }}</div>

				<hr class="border-slate-200 my-5">

				@if ($diskusi->file)
				<div class="mt-8 flex flex-wrap gap-2">
					<form method="POST" action="{{ route('peserta.kelas.materi.download', [$kelas, $diskusi]) }}">
					@csrf
					<button type="submit" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">Unduh file</button>
					</form>
				</div>
				@endif
			</div>
		</div>
	</div>
</x-layouts.app>
