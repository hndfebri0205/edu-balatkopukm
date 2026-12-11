<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-900 leading-tight">
            {{ __('Progress Pembelajaran') }}
        </h2>
    </x-slot>

    <div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Hero Banner -->
            <div class="rounded-3xl border-2 border-slate-900 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 p-6 sm:p-8 text-white shadow-[5px_5px_0px_0px_#0f172a]">
                <span class="inline-block rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] mb-2">
                    Monitoring
                </span>
                <h3 class="text-3xl font-black text-white">Progress Pembelajaran</h3>
                <p class="max-w-2xl text-xs sm:text-sm font-medium text-blue-100">Pantau ketuntasan modul dan materi di setiap kelas yang Anda ikuti.</p>
            </div>

            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
                <h3 class="text-xl font-black text-slate-900 mb-5 flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-emerald-500 inline-block"></span>
                    <span>Progres Kelas Berjalan</span>
                </h3>

                @if($enrollments->count() > 0)
                    <div class="space-y-4">
                        @foreach($enrollments as $enrollment)
                            @php
                                $progressSummary = ($progressByKelasId ?? collect())->get($enrollment->kelas_id);
                                $pct = $progressSummary['percentage'] ?? 0;
                                $completedStages = $progressSummary['completed_stages'] ?? 0;
                                $totalStages = $progressSummary['total_stages'] ?? 0;
                                $isDone = $pct >= 100;
                                $stageItems = [
                                    ['label' => 'Presensi', 'done' => $progressSummary['attendance_done'] ?? false, 'applicable' => $progressSummary['attendance_applicable'] ?? false],
                                    ['label' => 'Pretest', 'done' => $progressSummary['pretest_done'] ?? false, 'applicable' => $progressSummary['pretest_applicable'] ?? false],
                                    ['label' => 'Materi', 'done' => $progressSummary['material_done'] ?? false, 'applicable' => $progressSummary['material_applicable'] ?? false],
                                    ['label' => 'Diskusi', 'done' => $progressSummary['discussion_done'] ?? false, 'applicable' => $progressSummary['discussion_applicable'] ?? false],
                                    ['label' => 'Post Test', 'done' => $progressSummary['posttest_done'] ?? false, 'applicable' => $progressSummary['posttest_applicable'] ?? false],
                                    ['label' => 'Evaluasi', 'done' => $progressSummary['evaluation_done'] ?? false, 'applicable' => $progressSummary['evaluation_applicable'] ?? false],
                                    ['label' => 'Tugas', 'done' => $progressSummary['assignment_done'] ?? false, 'applicable' => $progressSummary['assignment_applicable'] ?? false],
                                ];
                            @endphp
                            <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-5 shadow-[3px_3px_0px_0px_#0f172a]">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                    <div>
                                        <a href="{{ route('peserta.kelas.show', $enrollment->kelas) }}" class="font-black text-base text-slate-900 hover:text-blue-700 hover:underline">
                                            {{ $enrollment->kelas->nama }}
                                        </a>
                                        @if ($enrollment->kelas->program)
                                            <p class="text-xs font-bold text-slate-600">{{ $enrollment->kelas->program->nama }}</p>
                                        @endif
                                    </div>
                                    <span class="inline-flex w-fit rounded-full border-2 border-slate-900 {{ $isDone ? 'bg-emerald-300' : 'bg-sky-200' }} px-3 py-0.5 text-xs font-black text-slate-950 uppercase shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                                        {{ $isDone ? 'Selesai' : ucfirst($enrollment->status ?? 'Aktif') }}
                                    </span>
                                </div>
                                <div
                                    class="w-full rounded-full border-2 border-slate-900 bg-slate-200 h-4 p-0.5 overflow-hidden"
                                    role="progressbar"
                                    aria-valuenow="{{ $pct }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-label="Progres kelas {{ $enrollment->kelas->nama }}"
                                >
                                    <div class="{{ $isDone ? 'bg-emerald-500' : 'bg-blue-600' }} h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs font-bold text-slate-700">
                                    <span>
                                        Ketuntasan Tahapan
                                        @if ($totalStages > 0)
                                            ({{ $completedStages }}/{{ $totalStages }} tahap aktif)
                                        @endif
                                    </span>
                                    <span class="{{ $isDone ? 'text-emerald-700' : 'text-blue-700' }} font-black">{{ $pct }}% Selesai</span>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($stageItems as $stage)
                                        @if (! $stage['applicable'])
                                            <span class="rounded-full border border-slate-300 bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">
                                                {{ $stage['label'] }}: Dilewati
                                            </span>
                                        @elseif ($stage['done'])
                                            <span class="rounded-full border border-slate-900 bg-emerald-300 px-2.5 py-0.5 text-[11px] font-black text-slate-950">
                                                ✓ {{ $stage['label'] }}
                                            </span>
                                        @else
                                            <span class="rounded-full border border-slate-300 bg-white px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                                                Belum: {{ $stage['label'] }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center text-sm font-bold text-slate-500">
                        Anda belum terdaftar di kelas manapun.
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-layouts.app>
