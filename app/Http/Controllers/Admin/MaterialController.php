<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMaterialRequest;
use App\Http\Requests\Admin\UpdateMaterialRequest;
use App\Models\Materi;
use App\Models\Kelas;
use App\Services\MaterialAccessService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Materi::with(['kelas.mentor', 'creator'])
            ->when(request('q'), fn($q) => $q->where('judul', 'like', '%'.request('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.materi.index', compact('materials'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materi.create', compact('kelas'));
    }

    public function store(StoreMaterialRequest $request, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        $data['pertemuan'] = $data['pertemuan'] ?? 1;
        $data['urutan'] = $data['urutan'] ?? ((int) Materi::where('kelas_id', $data['kelas_id'])->max('urutan') + 1);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        }

        $materi = Materi::create($data);

        $judulLower = strtolower((string) $materi->judul);
        if ($materi->kelas && ! str_starts_with($judulLower, 'diskusi:') && ! str_starts_with($judulLower, 'evaluasi:')) {
            $materialAccessService->resetStageCompletionForClass($materi->kelas, 'material_completed_at');
        }

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil dibuat.');
    }

    public function edit(Materi $material)
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materi.edit', ['material' => $material, 'kelas' => $kelas]);
    }

    public function update(UpdateMaterialRequest $request, Materi $material, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $data = $request->validated();
        $data['pertemuan'] = $data['pertemuan'] ?? $material->pertemuan ?? 1;
        $data['urutan'] = $data['urutan'] ?? $material->urutan ?? 1;

        if ($request->hasFile('file')) {
            if ($material->file) {
                Storage::disk('public')->delete($material->file);
            }
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        } else {
            unset($data['file']);
        }

        $oldKelas = $material->kelas;
        $oldKelasId = (int) $material->kelas_id;
        $wasRegular = $this->isRegularLearningMaterial($material->judul);

        $material->update($data);
        $material->load('kelas');

        $newKelas = $material->kelas;
        $newKelasId = (int) $material->kelas_id;
        $isRegular = $this->isRegularLearningMaterial($material->judul);

        if ($oldKelas && $wasRegular && ($oldKelasId !== $newKelasId || ! $isRegular)) {
            $materialAccessService->resetStageCompletionForClass($oldKelas, 'material_completed_at');
        }

        if ($newKelas && $isRegular && ($oldKelasId !== $newKelasId || ! $wasRegular)) {
            $materialAccessService->resetStageCompletionForClass($newKelas, 'material_completed_at');
        }

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $material, MaterialAccessService $materialAccessService): RedirectResponse
    {
        if ($material->file) {
            Storage::disk('public')->delete($material->file);
        }

        $kelas = $material->kelas;
        $wasRegular = $this->isRegularLearningMaterial($material->judul);
        $material->delete();

        if ($kelas && $wasRegular) {
            $materialAccessService->resetStageCompletionForClass($kelas, 'material_completed_at');
        }

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil dihapus.');
    }

    public function bulkDestroy(Request $request, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);

        $materials = Materi::with('kelas')->whereIn('id', $ids)->get();
        $affectedClasses = collect();

        foreach ($materials as $m) {
            if ($m->file) {
                Storage::disk('public')->delete($m->file);
            }
            if ($m->kelas && $this->isRegularLearningMaterial($m->judul)) {
                $affectedClasses->put((int) $m->kelas_id, $m->kelas);
            }
            $m->delete();
        }

        foreach ($affectedClasses as $kelas) {
            $materialAccessService->resetStageCompletionForClass($kelas, 'material_completed_at');
        }

        return redirect()->route('admin.materi.index')->with('status', 'Materi terpilih berhasil dihapus.');
    }

    private function isRegularLearningMaterial(?string $judul): bool
    {
        $judulLower = strtolower((string) $judul);

        return ! str_starts_with($judulLower, 'diskusi:') && ! str_starts_with($judulLower, 'evaluasi:');
    }
}
