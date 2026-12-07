<x-layouts.app>
	<div class="min-h-full bg-[#F0F5FF] py-6 sm:py-8 lg:py-10">
		<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

			@php
				$submissionStatus = $flowState['evaluation_submitted'] ?? false;
				$accessStatus = $flowState['evaluation_open'] ?? false;
			@endphp

			<!-- Navigasi Kembali -->
			<div>
				<a href="{{ $isSingleView ? route('peserta.kelas.evaluasi.index', ['kelas' => $kelas]) : route('peserta.kelas.show', ['kelas' => $kelas]) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-white px-4 py-2 text-xs font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-slate-50 hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all">
					<flux:icon name="arrow-left" class="size-3.5" />
					<span>{{ $isSingleView ? 'Kembali ke Daftar Evaluasi' : 'Kembali ke ' . $kelas->nama }}</span>
				</a>
			</div>

			<!-- Hero Banner Claymorphic -->
			<section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
				<div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
					<div class="space-y-2 max-w-2xl">
						<div class="flex flex-wrap items-center gap-2">
							<span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
								<flux:icon name="star" class="size-3.5" />
								<span>Evaluasi Mutu Pelatihan</span>
							</span>
							<span class="rounded-full border-2 border-slate-900 {{ $submissionStatus ? 'bg-emerald-300 text-slate-950' : ($accessStatus ? 'bg-amber-300 text-slate-950' : 'bg-slate-200 text-slate-800') }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
								{{ $submissionStatus ? 'Terkirim & Selesai' : ($accessStatus ? 'Terbuka Untuk Diisi' : 'Terkunci') }}
							</span>
						</div>
						<h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white leading-tight">Lembar Evaluasi & Umpan Balik</h1>
						<p class="text-xs sm:text-sm font-medium text-blue-100">
							Kelas: <span class="font-bold text-white">{{ $kelas->nama }}</span> · Penilaian Anda sangat berharga untuk peningkatan mutu kurikulum dan layanan Balatkop UKM.
						</p>
					</div>

					<!-- Stat Box -->
					<div class="rounded-2xl border-2 border-slate-900 bg-amber-300 px-5 py-3 text-center sm:text-right text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] shrink-0">
						<p class="text-[10px] font-black uppercase tracking-wider text-slate-800">Status Pengiriman</p>
						<p class="mt-0.5 text-base sm:text-lg font-black text-slate-950">{{ $submissionStatus ? '✓ Terkirim' : 'Belum Dikirim' }}</p>
					</div>
				</div>
			</section>

			<!-- Notifikasi & Status -->
			@if (session('status'))
				<div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 p-4 text-center font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
					<div class="flex items-center justify-center gap-2">
						<flux:icon name="check-circle" class="size-5" />
						<span>{{ session('status') }}</span>
					</div>
				</div>
			@endif

			@if (session('error'))
				<div class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
					<div class="flex items-center gap-2">
						<flux:icon name="exclamation-circle" class="size-5" />
						<span>{{ session('error') }}</span>
					</div>
				</div>
			@endif

			@if ($errors->any())
				<div class="rounded-2xl border-2 border-slate-900 bg-rose-200 p-4 text-xs font-bold text-rose-950 shadow-[3px_3px_0px_0px_#0f172a]">
					<ul class="list-disc pl-5 space-y-1">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<!-- Main Grid Claymorphic -->
			<div class="grid gap-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(320px,0.7fr)]">
				<!-- Kolom Kiri: Instrumen & Tautan Evaluasi -->
				<div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a] space-y-6">
					<div class="flex items-center justify-between pb-4 border-b-2 border-slate-900">
						<div>
							<h2 class="text-xl sm:text-2xl font-black text-slate-900">Kuesioner Evaluasi</h2>
							<p class="mt-0.5 text-xs font-medium text-slate-500">Silakan isi instrumen evaluasi yang disediakan mentor berikut ini.</p>
						</div>
						<span class="rounded-full border-2 border-slate-900 {{ $submissionStatus ? 'bg-emerald-300 text-slate-950' : 'bg-amber-200 text-slate-950' }} px-3 py-0.5 text-xs font-black shadow-[1.5px_1.5px_0px_0px_#0f172a]">
							{{ $submissionStatus ? 'Selesai' : 'Wajib Diisi' }}
						</span>
					</div>

					<!-- Uraian / Daftar Evaluasi -->
					@if ($evaluations->isEmpty())
						<div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-6 text-center text-xs sm:text-sm font-bold text-slate-600 shadow-[2px_2px_0px_0px_#0f172a]">
							Belum ada instrumen evaluasi yang dipublikasikan oleh mentor pada kelas ini.
						</div>
					@else
						<div class="space-y-4">
							@foreach ($evaluations as $evaluation)
								@php
									$cleanTitle = preg_replace('/^Evaluasi:\s*/i', '', $evaluation->judul);
								@endphp
								<div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 sm:p-6 shadow-[3px_3px_0px_0px_#0f172a] space-y-3">
									<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-200">
										<div class="space-y-1">
											@if ($isSingleView)
												<h3 class="text-base sm:text-lg font-black text-slate-900">{{ $cleanTitle }}</h3>
											@else
												<a href="{{ route('peserta.kelas.evaluasi.index', ['kelas' => $kelas, 'materi' => $evaluation]) }}" class="text-base sm:text-lg font-black text-blue-700 hover:underline">
													{{ $cleanTitle }}
												</a>
											@endif
											<p class="text-[11px] font-bold text-slate-500">Diterbitkan: {{ $evaluation->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
										</div>

										@if ($evaluation->url)
											<a href="{{ $evaluation->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 px-3.5 py-1.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all shrink-0">
												<flux:icon name="arrow-top-right-on-square" class="size-3.5" />
												<span>Buka Google Form</span>
											</a>
										@endif
									</div>

									@if ($evaluation->isi)
										<div class="text-xs sm:text-sm font-medium text-slate-700 leading-relaxed whitespace-pre-wrap">
											{{ $evaluation->isi }}
										</div>
									@endif

									@if ($evaluation->url)
										<div class="rounded-xl border border-slate-300 bg-white p-3 text-xs font-medium text-slate-600 flex items-center justify-between gap-2">
											<span class="truncate">Tautan eksternal: <code class="text-blue-700 font-bold">{{ $evaluation->url }}</code></span>
											<a href="{{ $evaluation->url }}" target="_blank" rel="noopener noreferrer" class="font-black text-blue-700 hover:underline shrink-0">Buka ↗</a>
										</div>
									@endif
								</div>
							@endforeach
						</div>
					@endif

					<!-- Catatan Panduan -->
					<div class="rounded-2xl border-2 border-slate-900 bg-blue-50/70 p-4 shadow-[2px_2px_0px_0px_#0f172a] text-xs font-bold text-blue-950">
						<div class="flex items-start gap-2.5">
							<span class="text-base leading-none">📋</span>
							<p class="leading-relaxed">
								Setelah selesai mengisi kuesioner pada link formulir eksternal (Google Form), silakan klik tombol <strong>Konfirmasi Selesai Isi Evaluasi</strong> di panel kanan agar modul <strong>Penugasan Akhir</strong> terbuka.
							</p>
						</div>
					</div>

					<!-- Tombol Kembali -->
					<div class="pt-2">
						<a href="{{ $isSingleView ? route('peserta.kelas.evaluasi.index', ['kelas' => $kelas]) : route('peserta.kelas.show', ['kelas' => $kelas]) }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-900 bg-slate-50 hover:bg-slate-100 px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
							<flux:icon name="arrow-uturn-left" class="size-3.5" />
							<span>{{ $isSingleView ? 'Kembali ke Daftar Evaluasi' : 'Kembali ke Halaman Kelas' }}</span>
						</a>
					</div>
				</div>

				<!-- Kolom Kanan: Status & Form Konfirmasi -->
				<div class="space-y-6">
					<!-- Kartu Ringkasan Status -->
					<div class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a]">
						<h3 class="text-xs font-black uppercase tracking-wider text-slate-500 pb-3 border-b-2 border-slate-900">
							Status Alur Pembelajaran
						</h3>
						<dl class="mt-4 space-y-3 text-xs sm:text-sm">
							<div class="flex items-center justify-between pb-2 border-b border-slate-200">
								<dt class="font-bold text-slate-600">Akses Evaluasi</dt>
								<dd class="font-black">
									<span class="rounded-full border border-slate-900 {{ $accessStatus ? 'bg-sky-200 text-slate-950' : 'bg-slate-200 text-slate-700' }} px-2.5 py-0.5 text-xs font-black">
										{{ $accessStatus ? 'Terbuka' : 'Terkunci' }}
									</span>
								</dd>
							</div>
							<div class="flex items-center justify-between pb-2 border-b border-slate-200">
								<dt class="font-bold text-slate-600">Status Kirim</dt>
								<dd class="font-black">
									<span class="rounded-full border border-slate-900 {{ $submissionStatus ? 'bg-emerald-300 text-slate-950' : 'bg-amber-200 text-slate-950' }} px-2.5 py-0.5 text-xs font-black">
										{{ $submissionStatus ? 'Terkirim' : 'Belum Dikirim' }}
									</span>
								</dd>
							</div>
							<div class="flex items-center justify-between">
								<dt class="font-bold text-slate-600">Tahap Berikutnya</dt>
								<dd class="font-bold text-slate-800">Modul Penugasan</dd>
							</div>
						</dl>
					</div>

					<!-- Kartu Aksi Konfirmasi Evaluasi -->
					<div class="rounded-3xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0px_0px_#0f172a] space-y-4">
						<div>
							<div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-[10px] font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
								<flux:icon name="check-badge" class="size-3" />
								<span>Aksi Penyelesaian</span>
							</div>
							<h4 class="mt-2 text-base font-black text-slate-900">Konfirmasi Evaluasi</h4>
							<p class="mt-1 text-xs font-medium text-slate-600 leading-relaxed">
								@if ($submissionStatus)
									Umpan balik evaluasi Anda telah tercatat pada sistem. Tahap penugasan sudah dapat diakses.
								@elseif ($accessStatus)
									Tekan tombol konfirmasi di bawah ini setelah Anda tuntas mengisi kuesioner evaluasi.
								@else
									Tahap evaluasi masih terkunci. Harap selesaikan tahapan kuis dan materi terlebih dahulu.
								@endif
							</p>
						</div>

						@if (! $submissionStatus && $accessStatus)
							<div class="pt-2">
								<form method="POST" action="{{ route('peserta.kelas.evaluasi.submit', $kelas) }}">
									@csrf
									<button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-900 bg-amber-400 hover:bg-amber-300 px-5 py-3 text-xs sm:text-sm font-black text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
										<flux:icon name="check" class="size-4" />
										<span>Konfirmasi Selesai Isi Evaluasi</span>
									</button>
								</form>
							</div>
						@elseif ($submissionStatus)
							<div class="rounded-2xl border-2 border-slate-900 bg-emerald-100 p-4 text-center text-xs font-black text-emerald-950 shadow-[2px_2px_0px_0px_#0f172a]">
								✓ Evaluasi Telah Terkirim
							</div>
						@endif
					</div>
				</div>
			</div>

		</div>
	</div>
</x-layouts.app>
