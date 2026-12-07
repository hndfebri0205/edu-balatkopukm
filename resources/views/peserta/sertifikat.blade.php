<x-layouts.app>
	<div class="min-h-full bg-[#F0F5FF] py-6 sm:py-8 lg:py-10">
		<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

			<!-- Hero Banner Claymorphic -->
			<section class="relative overflow-hidden rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 px-6 py-8 text-white shadow-[5px_5px_0px_0px_#0f172a] sm:px-8">
				<div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
					<div class="space-y-2 max-w-2xl">
						<div class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-300 px-3 py-0.5 text-xs font-black uppercase text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
							<flux:icon name="academic-cap" class="size-3.5" />
							<span>Kelulusan Pelatihan</span>
						</div>
						<h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white leading-tight">Sertifikat Resmi Pelatihan</h1>
						<p class="text-xs sm:text-sm font-medium text-blue-100">
							Daftar sertifikat kelulusan yang telah diterbitkan untuk program pelatihan yang telah Anda tuntaskan di Balatkop UKM.
						</p>
					</div>

					<div class="rounded-2xl border-2 border-slate-900 bg-emerald-300 px-5 py-3 text-center sm:text-right text-slate-950 shadow-[3px_3px_0px_0px_#0f172a] shrink-0">
						<p class="text-[10px] font-black uppercase tracking-wider text-slate-800">Total Sertifikat</p>
						<p class="mt-0.5 text-2xl font-black text-slate-950 tabular-nums">{{ $completedEnrollments->count() }}</p>
					</div>
				</div>
			</section>

			<!-- Container Kartu Sertifikat -->
			<section class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-8 shadow-[5px_5px_0px_0px_#0f172a] space-y-6">
				<div class="flex items-center justify-between pb-4 border-b-2 border-slate-900">
					<div>
						<h2 class="text-lg sm:text-xl font-black text-slate-900">Daftar Sertifikat Terbit</h2>
						<p class="text-xs font-medium text-slate-500">Sertifikat dapat diunduh dalam format digital.</p>
					</div>
					<span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-950 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
						Terverifikasi
					</span>
				</div>

				@if ($completedEnrollments->count() > 0)
					<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
						@foreach ($completedEnrollments as $enrollment)
							<div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 shadow-[3px_3px_0px_0px_#0f172a] flex flex-col justify-between space-y-4">
								<div class="space-y-2">
									<div class="flex items-center justify-between">
										<span class="rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-[10px] font-black text-slate-950">
											Lulus
										</span>
										<span class="text-[11px] font-bold text-slate-500">
											{{ $enrollment->updated_at->translatedFormat('d M Y') }}
										</span>
									</div>
									<h3 class="text-base font-black text-slate-900 leading-snug">{{ $enrollment->kelas->nama }}</h3>
									<p class="text-xs font-medium text-slate-600">Diselesaikan oleh Anda pada tanggal {{ $enrollment->updated_at->translatedFormat('d F Y') }}.</p>
								</div>

								<div class="pt-2">
									<a href="#" class="inline-flex items-center justify-center gap-2 w-full rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs font-black text-white shadow-[2px_2px_0px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
										<flux:icon name="arrow-down-tray" class="size-3.5" />
										<span>Unduh Sertifikat Digital</span>
									</a>
								</div>
							</div>
						@endforeach
					</div>
				@else
					<div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center space-y-2">
						<div class="text-3xl">🎓</div>
						<p class="text-sm font-black text-slate-800">Belum Ada Sertifikat Kelulusan</p>
						<p class="text-xs font-medium text-slate-500 max-w-md mx-auto">
							Selesaikan semua tahapan kelas termasuk presensi, pretest, materi, diskusi, post test, evaluasi, dan tugas untuk mendapatkan sertifikat.
						</p>
					</div>
				@endif
			</section>

		</div>
	</div>
</x-layouts.app>
